<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$legacyRoot = dirname(__DIR__, 3).'/mohnispanails';
$passwordFile = dirname($legacyRoot).'/.mohni-old-password';
$credentials = is_readable($passwordFile) ? file($passwordFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$user = $_SERVER['PHP_AUTH_USER'] ?? '';
$password = $_SERVER['PHP_AUTH_PW'] ?? '';
if ($user === '') {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (stripos($header, 'Basic ') === 0) {
        [$user, $password] = array_pad(explode(':', (string) base64_decode(substr($header, 6), true), 2), 2, '');
    }
}
$authorized = false;
foreach ($credentials ?: [] as $credential) {
    [$name, $hash] = explode(':', $credential, 2);
    if (hash_equals($name, $user) && password_verify($password, $hash)) {
        $authorized = true;
        break;
    }
}
header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex, nofollow');
if (! $authorized) {
    header('WWW-Authenticate: Basic realm="Mohni Old Website"', true, 401);
    echo 'Enter the archive username and password.';
    exit;
}

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$path = preg_replace('~^/(?:modern/)?old(?:/|$)~', '', $path);
$public = $legacyRoot.'/public/';
$directory = explode('/', $path, 2)[0];
if (in_array($directory, ['css', 'fonts', 'images', 'js', 'storage'], true) || $path === 'favicon.ico') {
    $root = realpath($public.$directory);
    $asset = realpath($public.$path);
    $types = [
        'css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'avif' => 'image/avif',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf',
        'otf' => 'font/otf', 'eot' => 'application/vnd.ms-fontobject',
        'pdf' => 'application/pdf', 'mp4' => 'video/mp4',
    ];
    $type = $asset ? ($types[strtolower(pathinfo($asset, PATHINFO_EXTENSION))] ?? null) : null;
    if (! $asset || ! $root || ! is_file($asset) || ! $type
        || ($asset !== $root && strpos($asset, $root.DIRECTORY_SEPARATOR) !== 0)) {
        http_response_code(404);
        exit;
    }
    header('X-Content-Type-Options: nosniff');
    header('Content-Type: '.$type);
    header('Content-Length: '.filesize($asset));
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        readfile($asset);
    }
    exit;
}

if (is_file($legacyRoot.'/storage/framework/maintenance.php')) {
    require $legacyRoot.'/storage/framework/maintenance.php';
}

require $legacyRoot.'/vendor/autoload.php';
$app = require $legacyRoot.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$app['config']->set([
    'session.cookie' => 'mohni_legacy_session',
    'session.path' => '/old',
    'session.secure' => true,
]);

$request = Request::capture();
$response = $kernel->handle($request);

$prefixLocalUrl = static function (string $url): string {
    $localUrl = preg_replace('~^(?:https?:)?//(?:www\\.)?mohnispanails\\.com(?=/|$|[?#])~i', '', $url);
    if ($localUrl === '') {
        return '/old/';
    }
    if ($localUrl[0] === '/' && strpos($localUrl, '//') !== 0
        && $localUrl !== '/old' && strpos($localUrl, '/old/') !== 0
        && strpos($localUrl, '/old?') !== 0 && strpos($localUrl, '/old#') !== 0) {
        return '/old'.$localUrl;
    }
    return $localUrl;
};

if ($response->headers->has('Location')) {
    $response->headers->set('Location', $prefixLocalUrl($response->headers->get('Location')));
}
if (is_string($response->getContent()) && strpos((string) $response->headers->get('Content-Type'), 'text/html') !== false) {
    $response->setContent(preg_replace_callback(
        '~(\\b(?:href|src|action|poster)\\s*=\\s*)(["\'])(.*?)\\2~is',
        static fn (array $matches): string => $matches[1].$matches[2].$prefixLocalUrl($matches[3]).$matches[2],
        $response->getContent()
    ));
}

$response->headers->set('Cache-Control', 'private, no-store');
$response->headers->set('X-Robots-Tag', 'noindex, nofollow');
$response->send();
$kernel->terminate($request, $response);
