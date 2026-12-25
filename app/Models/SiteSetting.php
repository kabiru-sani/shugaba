<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function allAsMap(): array
    {
        if (! Schema::hasTable('site_settings')) {
            return [];
        }

        return static::query()->pluck('value', 'key')->toArray();
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $record = static::query()->where('key', $key)->first();

        return $record ? $record->value : $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }
}
