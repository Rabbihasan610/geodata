<?php

namespace GeoData\Models;

use GeoData\Traits\GeoLangDB;
use Illuminate\Database\Eloquent\Model;

class GeoCountry extends Model
{

    use GeoLangDB;

    protected $guarded = ['id'];

    public function geostates()
    {
        return $this->hasMany(GeoState::class);
    }
}
