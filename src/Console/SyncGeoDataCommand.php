<?php

namespace GeoData\Console;

use GeoData\Jobs\SyncCityJob;
use GeoData\Jobs\SyncStateJob;
use GeoData\Jobs\SyncCountryJob;
use GeoData\Models\GeoCountry;
use GeoData\Models\GeoState;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncGeoDataCommand extends Command
{
    protected $signature = 'geo:sync
        {--locale=en : Locale to fetch}
        {--per_page=15 : Number of items per page}
        {--paginate=true : Paginate or not}';

    protected $description = 'Sync country, state, and city data from external API';

    public function handle()
    {
        $locales = ['en', 'ar'];

        foreach ($locales as $locale) {
            $response = Http::get('https://country-api.economicinc.com/api/countries', [
                'locale' => $locale,
                'paginate' => false,
            ]);

            $json = $response->json();

            if (isset($json['success'], $json['data']) && $json['success']) {
                foreach ($json['data'] as $country) {
                    SyncCountryJob::dispatch($country, $locale);
                }
            } else {
                Log::error("GeoData: Failed to fetch countries for locale: $locale", $json ?? []);
            }
        }

        $this->info('Country jobs dispatched successfully!');


        foreach (GeoCountry::cursor() as $country) {
            foreach ($locales as $locale) {
                $response = Http::get("https://country-api.economicinc.com/api/state-with-country/{$country->id}", [
                    'locale' => $locale
                ]);

                $json = $response->json();
                if (isset($json['success'], $json['data']) && $json['success']) {
                    foreach ($json['data'] as $state) {
                        SyncStateJob::dispatch($state, $country->id, $locale);
                    }
                } else {
                    Log::error("GeoData: Failed to fetch states for country_id: {$country->id}, locale: $locale", $json ?? []);
                }
            }
        }

        $this->info('State jobs dispatched successfully!');
    }
}
