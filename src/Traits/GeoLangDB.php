<?php

namespace GeoData\Traits;

use GeoData\Models\GeoTranslator;

trait GeoLangDB
{
    public function geolang(string $key, string $type, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        $translation = GeoTranslator::where('key', $key)
            ->where('type', $type)
            ->where('locale', $locale)
            ->first();

        return $translation?->value ?? $this->{$key};
    }
}
