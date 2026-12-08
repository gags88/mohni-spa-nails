<?php

namespace App\Services\Square;

final class ServiceDisplayName
{
    public const LASER_CATEGORIES = [
        'Women' => 'Women laser services',
        'Men' => 'Men laser services',
        'Promotions' => 'Laser Promotions',
    ];

    public const HAIR_REMOVAL_CATEGORIES = [
        'waxing' => 'Waxing',
        'threading' => 'Threading',
    ];

    private const PREFIXES = [
        'Women laser services' => 'Women’s Laser Hair Removal',
        'Men laser services' => 'Men’s Laser Hair Removal',
        'Laser Promotions' => 'Laser Promotion',
        'Waxing' => 'Waxing',
        'Threading' => 'Threading',
    ];

    public static function forCategory(string $category, string $name): string
    {
        $prefix = self::PREFIXES[$category] ?? '';

        return $prefix === '' ? $name : $prefix.' — '.$name;
    }
}
