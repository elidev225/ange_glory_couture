<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Translatable
{
    /**
     * Validation rules for a translatable field: at least one language is required when `$required`.
     *
     * @return array<string, list<string>>
     */
    public static function rules(string $field, bool $required = true, int $max = 255): array
    {
        $rules = [$field => ['nullable', 'array']];

        foreach (config('app.supported_locales') as $locale) {
            $others = collect(config('app.supported_locales'))->reject(fn (string $other): bool => $other === $locale)
                ->map(fn (string $other): string => "{$field}.{$other}")->implode(',');

            $rules["{$field}.{$locale}"] = array_values(array_filter([
                $required ? "required_without:{$others}" : 'nullable',
                'nullable',
                'string',
                "max:{$max}",
            ]));
        }

        return $rules;
    }

    /**
     * Normalise submitted translations to ["fr" => "...", "en" => "..."].
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, string>
     */
    public static function clean(?array $values): array
    {
        return collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $locale): array => [$locale => trim((string) ($values[$locale] ?? ''))])
            ->all();
    }

    /**
     * Build a unique slug for the model from its translated name.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, string>  $name
     */
    public static function uniqueSlug(string $modelClass, array $name, ?int $ignoreId = null): string
    {
        $base = Str::slug(collect($name)->filter()->first() ?? 'element') ?: 'element';
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
