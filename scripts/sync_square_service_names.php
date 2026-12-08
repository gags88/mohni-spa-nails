<?php

declare(strict_types=1);

use App\Services\Square\ServiceDisplayName;
use App\Services\Square\SquareClient;
use Illuminate\Contracts\Console\Kernel;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

function writableCatalogItem(array $item): array
{
    unset($item['created_at'], $item['updated_at'], $item['is_deleted']);
    unset($item['item_data']['description_plaintext']);

    foreach ($item['item_data']['variations'] as &$variation) {
        unset($variation['created_at'], $variation['updated_at'], $variation['is_deleted']);
    }
    unset($variation);

    return $item;
}

function serviceNameTargets(): array
{
    $targets = [];
    foreach (ServiceDisplayName::HAIR_REMOVAL_CATEGORIES as $menu => $category) {
        foreach (config('service-pricing.'.$menu.'.groups') as $group) {
            foreach ($group['items'] as $item) {
                $targets[$category][] = $item['name'];
            }
        }
    }

    foreach (ServiceDisplayName::LASER_CATEGORIES as $audience => $category) {
        foreach (config('laser-pricing.'.$audience) as $section) {
            foreach ($section as [$name]) {
                $targets[$category][] = $name;
            }
        }
    }

    return $targets;
}

try {
    $options = getopt('', ['apply'], $argumentIndex);
    if ($argumentIndex !== $argc) {
        throw new RuntimeException('Usage: php scripts/sync_square_service_names.php [--apply]');
    }

    $square = new class extends SquareClient {
        public function saveNames(array $objects): void
        {
            $result = $this->request('POST', '/v2/catalog/batch-upsert', [
                'idempotency_key' => 'mohni-service-names-'.substr(hash('sha256', json_encode($objects, JSON_THROW_ON_ERROR)), 0, 40),
                'batches' => [['objects' => $objects]],
            ]);
            if (!empty($result['errors'])) {
                throw new RuntimeException('Square returned errors when saving service names.');
            }
        }
    };
    if (!$square->configured() || $square->environment() !== 'production' || $square->locationId() !== 'LDNGWM2MCEDEJ') {
        throw new RuntimeException('Configure the Mohni production Square location first.');
    }

    $categories = array_column($square->catalogCategories(), 'category_data', 'id');
    $itemsByCategoryAndName = [];
    foreach ($square->appointmentServices() as $item) {
        $data = $item['item_data'];
        $category = $categories[$data['reporting_category']['id'] ?? '']['name'] ?? '';
        $itemsByCategoryAndName[$category][$data['name']][] = $item;
    }

    $before = [];
    $updates = [];
    $matched = 0;
    foreach (serviceNameTargets() as $category => $names) {
        $items = $itemsByCategoryAndName[$category] ?? [];
        foreach ($names as $name) {
            $label = ServiceDisplayName::forCategory($category, $name);
            $matches = array_merge($items[$name] ?? [], $items[$label] ?? []);
            if (count($matches) !== 1 || empty($matches[0]['item_data']['variations'])) {
                throw new RuntimeException("Expected one existing Square item for {$category} / {$name}.");
            }
            $matched++;
            $item = $matches[0];
            if ($item['item_data']['name'] === $label) {
                continue;
            }

            echo $category.' | '.$name.' → '.$label.PHP_EOL;
            $id = $item['id'];
            $before[$id] = $item;
            $updated = writableCatalogItem($item);
            $updated['item_data']['name'] = $label;
            $updates[$id] = $updated;
        }
    }

    printf("%d matches, %d names to update.\n", $matched, count($updates));
    if (!isset($options['apply']) || !$updates) {
        exit(0);
    }

    umask(0077);
    $directory = storage_path('app/private/square-backups');
    if (!is_dir($directory) && !mkdir($directory, 0700, true)) {
        throw new RuntimeException('Could not create the backup directory.');
    }
    $backup = $directory.'/before-service-name-sync-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3)).'.json';
    $snapshot = json_encode($before, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR).PHP_EOL;
    if (file_put_contents($backup, $snapshot, LOCK_EX) !== strlen($snapshot)
        || hash_file('sha256', $backup) !== hash('sha256', $snapshot)) {
        throw new RuntimeException('Could not verify the Square catalog backup.');
    }
    echo 'Backup: '.$backup.PHP_EOL;

    $square->saveNames(array_values($updates));
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $live = array_column($square->appointmentServices(), null, 'id');
        $verified = 0;
        foreach ($updates as $id => $expected) {
            if (!isset($live[$id])) {
                continue;
            }
            $actual = writableCatalogItem($live[$id]);
            unset($actual['version'], $expected['version']);
            foreach ($actual['item_data']['variations'] as $index => &$variation) {
                unset($variation['version'], $expected['item_data']['variations'][$index]['version']);
            }
            unset($variation);

            if ($actual == $expected) {
                $verified++;
            }
        }
        if ($verified === count($updates)) {
            echo "Verified {$verified} updated Square names and their catalog settings.\n";
            exit(0);
        }
        sleep(2);
    }
    throw new RuntimeException("Square accepted the update, but only {$verified} of ".count($updates)." catalog items passed verification.");
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
}
