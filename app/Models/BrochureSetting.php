<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $row = static::query()->where('key', $key)->first();

        return $row ? $row->value : $default;
    }

    public static function getJson(string $key, array $default = []): array
    {
        $raw = static::getValue($key);
        if (! is_string($raw) || $raw === '') {
            return $default;
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : $default;
    }

    public static function setValue(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function setJson(string $key, array $value): void
    {
        static::setValue($key, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function allAsMap(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }
}
