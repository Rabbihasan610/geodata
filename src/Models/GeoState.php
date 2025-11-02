<?php

namespace GeoData\Models;

use GeoData\Traits\GeoLangDB;
use Illuminate\Database\Eloquent\Model;

class GeoState extends Model
{

    use GeoLangDB;

    protected $guarded = ['id'];

    public function geocountry()
    {
        return $this->belongsTo(GeoCountry::class);
    }

    public function geocities()
    {
        return $this->hasMany(GeoCity::class);
    }
}
