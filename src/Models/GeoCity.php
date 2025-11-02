<?php

namespace GeoData\Models;

use GeoData\Traits\GeoLangDB;
use Illuminate\Database\Eloquent\Model;

class GeoCity extends Model
{
    use GeoLangDB;

    protected $guarded = ['id'];

    public function geostate()
    {
        return $this->belongsTo(GeoState::class, 'geo_state_id', 'id');
    }

    public function geocountry()
    {
        return $this->belongsTo(GeoCountry::class, 'geo_country_id', 'id');
    }
}
