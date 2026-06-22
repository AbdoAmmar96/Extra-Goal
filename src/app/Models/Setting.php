<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];
    protected $casts = ['value' => 'array'];

    public static function get(string $key, $default = null)
    {
        return cache()->rememberForever("setting.$key", function () use ($key, $default) {
            $row = static::where('key', $key)->first();
            return $row ? $row->value : $default;
        });
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        cache()->forget("setting.$key");
    }

    protected static function booted(): void
    {
        static::saved(fn ($m) => cache()->forget("setting.{$m->key}"));
        static::deleted(fn ($m) => cache()->forget("setting.{$m->key}"));
    }
}
