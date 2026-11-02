<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Site-wide settings managed from the admin (contact details, social links, page texts, SEO…).
 *
 * Translatable values are stored as ["fr" => "...", "en" => "..."].
 */
class Settings
{
    private const CACHE_KEY = 'site-settings';

    /**
     * @var array<string, mixed>|null
     */
    private ?array $values = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $values = $this->all();

        if (array_key_exists($key, $values) && $values[$key] !== null && $values[$key] !== '') {
            return $values[$key];
        }

        return $default ?? (SettingDefaults::all()[$key] ?? null);
    }

    /**
     * Get a translatable setting in the current locale, falling back to the other locale.
     */
    public function text(string $key, ?string $locale = null): string
    {
        $value = $this->get($key);

        if (! is_array($value)) {
            return (string) $value;
        }

        $locale ??= app()->getLocale();

        if (filled($value[$locale] ?? null)) {
            return $value[$locale];
        }

        foreach (config('app.supported_locales') as $fallback) {
            if (filled($value[$fallback] ?? null)) {
                return $value[$fallback];
            }
        }

        return '';
    }

    /**
     * Split a translatable comma-separated setting into a clean list.
     *
     * @return list<string>
     */
    public function list(string $key): array
    {
        return collect(explode(',', $this->text($key)))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function put(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->values ??= Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => Setting::query()->pluck('value', 'key')->all(),
        );
    }
}
