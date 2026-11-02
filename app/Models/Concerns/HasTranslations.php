<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Stores translatable attributes as JSON objects keyed by locale ({"fr": "...", "en": "..."}).
 *
 * Models using this trait list their translatable attributes in a `$translatable` property
 * and cast them to `array`.
 */
trait HasTranslations
{
    /**
     * Get the value of a translatable attribute in the given (or current) locale,
     * falling back to the other supported locale when the requested one is empty.
     */
    public function tr(string $attribute, ?string $locale = null): string
    {
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return (string) $values;
        }

        $locale ??= app()->getLocale();

        if (filled($values[$locale] ?? null)) {
            return $values[$locale];
        }

        foreach (config('app.supported_locales') as $fallback) {
            if (filled($values[$fallback] ?? null)) {
                return $values[$fallback];
            }
        }

        return '';
    }

    /**
     * Case-insensitive search inside translatable (JSON) columns, on SQLite and MySQL alike.
     *
     * @param  Builder<static>  $query
     * @param  list<string>  $columns
     */
    public function scopeWhereTranslationLike(Builder $query, array $columns, string $term): void
    {
        $pattern = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($term)).'%';

        $query->where(function (Builder $inner) use ($columns, $pattern): void {
            foreach ($columns as $column) {
                $inner->orWhereRaw('LOWER(CAST('.$inner->getQuery()->getGrammar()->wrap($inner->qualifyColumn($column)).' AS CHAR)) LIKE ?', [$pattern]);
            }
        });
    }

    /**
     * Keep accented characters readable in the JSON columns so they can be searched with LIKE.
     *
     * @param  mixed  $value
     * @param  int  $flags
     * @return string|false
     */
    protected function asJson($value, $flags = 0)
    {
        return parent::asJson($value, $flags | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @return list<string>
     */
    public function translatableAttributes(): array
    {
        return $this->translatable;
    }
}
