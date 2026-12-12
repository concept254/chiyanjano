<?php

namespace App\Support;

class Icons
{
    private static ?array $icons = null;

    /** @return array<string, string> SVG inner markup keyed by Lucide icon name. */
    public static function all(): array
    {
        return self::$icons ??= require resource_path('icons.php');
    }

    public static function get(?string $name): string
    {
        return self::all()[$name] ?? self::all()['sparkles'];
    }
}
