<?php

namespace GeoData\Jobs;

use GeoData\Models\GeoCity;
use GeoData\Models\GeoState;
use GeoData\Models\GeoTranslator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SyncCityJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    protected array $city;
    protected int $country_id;
    protected int $state_id;
    protected string $locale;

    /**
     * Create a new job instance.
     *
     * @param array $city
     * @param int $state_id
     * @param string $locale
     */
    public function __construct(array $city, int $country_id, int $state_id, string $locale = 'en')
    {
        $this->city = $city;
        $this->country_id = $country_id;
        $this->state_id = $state_id;
        $this->locale = $locale;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $city = GeoCity::updateOrCreate(
            [
                'id' => $this->city['id'],
            ],
            [
                'geo_country_id' => $this->country_id,
                'geo_state_id' => $this->state_id,
                'name' => $this->city['name'] ?? null,
                'latitude' => $this->city['latitude'] ?? null,
                'longitude' => $this->city['longitude'] ?? null,
                'is_active' => 1,
            ]
        );

        // Add translation
        GeoTranslator::updateOrCreate(
            [
                'type' => 'city',
                'key' => $city->name,
                'locale' => $this->locale
            ],
            [
                'value' => $this->city['translator'][$this->locale] ?? $this->city['name']
            ]
        );
    }
}
