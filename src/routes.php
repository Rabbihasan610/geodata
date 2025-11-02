<?php

use GeoData\Models\GeoCity;
use GeoData\Models\GeoState;
use GeoData\Models\GeoTranslator;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/geo-data-test', function () {
        return response()->json(['message' => 'GeoData package route working!']);
    });


    Route::group(['prefix' => 'api'], function () {

        Route::get('/geo-states/{countryId}', function ($countryId) {
            $locale = app()->getLocale();

            $states = GeoState::where('geo_country_id', $countryId)
                ->select('id', 'name')
                ->get()
                ->map(function ($state) use ($locale) {
                    $translation = GeoTranslator::where('key', $state->name)
                        ->where('type', 'state')
                        ->where('locale', $locale)
                        ->first();

                    $state->name = $translation?->value ?? $state->name;
                    return $state;
                });

            return response()->json($states);
        });

        Route::get('/geo-cities/{stateId}', function ($stateId) {
            $locale = app()->getLocale();

            $cities = GeoCity::where('geo_state_id', $stateId)
                ->select('id', 'name')
                ->get()
                ->map(function ($city) use ($locale) {
                    $translation = GeoTranslator::where('key', $city->name)
                        ->where('type', 'city')
                        ->where('locale', $locale)
                        ->first();

                    $city->name = $translation?->value ?? $city->name;
                    return $city;
                });

            return response()->json($cities);
        });
    });
});
