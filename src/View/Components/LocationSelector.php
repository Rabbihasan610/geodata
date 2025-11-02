<?php

namespace GeoData\View\Components;

use Illuminate\View\Component;

class LocationSelector extends Component
{
    public $countries;
    public $selectedCountry;
    public $selectedState;
    public $selectedCity;

    public function __construct($countries, $selectedCountry = null, $selectedState = null, $selectedCity = null)
    {
        $this->countries = $countries;
        $this->selectedCountry = $selectedCountry;
        $this->selectedState = $selectedState;
        $this->selectedCity = $selectedCity;
    }

    public function render()
    {
        return view('geodata::components.location-selector');
    }
}
