<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            return Cache::remember("store_setting_{$key}", 300, function () use ($key, $default) {
                $row = static::where('key', $key)->first();

                return $row ? $row->value : $default;
            });
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("store_setting_{$key}");
    }

    public static function allMap(): array
    {
        try {
            return static::query()->pluck('value', 'key')->toArray();
        } catch (\Throwable) {
            return [];
        }
    }

    public static function money(float|int|string|null $amount): string
    {
        $symbol = (string) static::getValue('currency_symbol', 'Rs.');
        $decimals = (int) static::getValue('currency_decimals', 0);
        $num = (float) ($amount ?? 0);

        return $symbol.' '.number_format($num, $decimals);
    }
}
