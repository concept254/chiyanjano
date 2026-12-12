<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    /** @return array<string, string|null> Loaded once per request. */
    public static function map(): array
    {
        if (! app()->bound('site.settings')) {
            app()->instance('site.settings', static::query()->pluck('value', 'key')->all());
        }

        return app('site.settings');
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::map()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        app()->forgetInstance('site.settings');
    }
}
