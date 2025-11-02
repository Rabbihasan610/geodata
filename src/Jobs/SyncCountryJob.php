<?php

namespace GeoData\Jobs;

use Illuminate\Bus\Queueable;
use GeoData\Models\GeoCountry;
use GeoData\Models\GeoTranslator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SyncCountryJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    protected array $country;
    protected string $locale;

    public function __construct(array $country, string $locale = 'en')
    {
        $this->country = $country;
        $this->locale = $locale;
    }

    public function handle(): void
    {
        // Update or create the country record
        $country = GeoCountry::updateOrCreate(
            ['code' => $this->country['country_code']], // match by country code
            [
                'name' => $this->country['name'] ?? null,
                'capital' => $this->country['capital'] ?? null,
                'currency' => $this->country['currency'] ?? null,
                'currency_code' => $this->country['currency_code'] ?? null,
                'phone_code' => $this->country['phone_code'] ?? null,
                'currency_symbol' => $this->country['currency_symbol'] ?? null,
            ]
        );

        // Add translation
        GeoTranslator::updateOrCreate(
            [
                'type' => 'country',
                'key' => $country['name'],
                'locale' => $this->locale
            ],
            [
                'value' => $this->country['translator'][$this->locale] ?? $this->country['name']
            ]
        );
    }
}
