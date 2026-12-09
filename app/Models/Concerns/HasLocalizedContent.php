<?php

namespace App\Models\Concerns;

trait HasLocalizedContent
{
    public function translatedValue(string $key, ?string $locale = null, string $fallback = 'es'): ?string
    {
        $locale = $locale ?: app()->getLocale();

        $value = $this->getTranslation($key, $locale, false);

        if (filled($value)) {
            return $value;
        }

        return $this->getTranslation($key, $fallback, false) ?: null;
    }

    /**
     * True when this record has real copy in $locale. A product also needs
     * a description, so a Spanish fallback is never served as an Italian
     * (or German, or Portuguese) landing page.
     */
    public function hasLocaleCopy(string $locale): bool
    {
        if (! filled($this->getTranslation('name', $locale, false))) {
            return false;
        }

        if (! in_array('description', $this->translatable ?? [], true)) {
            return true;
        }

        return filled($this->getTranslation('description', $locale, false))
            || filled($this->getTranslation('short_description', $locale, false));
    }
}
