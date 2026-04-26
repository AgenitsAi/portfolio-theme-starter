<?php
namespace App;

class Config
{
    private static array $config = [
        'app_name' => 'Portfolio Theme Starter',
        'debug' => true,
        'timezone' => 'UTC',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$config[$key] ?? $default;
    }
}
