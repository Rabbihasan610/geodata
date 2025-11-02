<?php

namespace GeoData\Jobs;

use GeoData\Models\GeoState;
use GeoData\Models\GeoTranslator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SyncStateJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    protected array $state;
    protected int $country_id;
    protected string $locale;

    public function __construct(array $state, int $country_id, string $locale = 'en')
    {
        $this->state = $state;
        $this->country_id = $country_id;
        $this->locale = $locale;
    }

    public function handle(): void
    {
        $state = GeoState::updateOrCreate(
            ['id' => $this->state['id']],
            [
                'geo_country_id' => $this->country_id,
                'name' => $this->state['name'] ?? null,
                'is_active' => 1,
            ]
        );

        GeoTranslator::updateOrCreate(
            [
                'type' => 'state',
                'key' => $state['name'],
                'locale' => $this->locale
            ],
            [
                'value' => $this->state['translator'][$this->locale] ?? $this->state['name']
            ]
        );
    }
}
