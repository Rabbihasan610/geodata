@push('style')
<style>
    .select2-container--default .select2-selection--single {
        height: 45px;
        border: 1px solid #0d6ac7 !important;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 2.2;
        padding-left: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 45px;
        border: 1px solid #8224e3;
        border-radius: 0.375rem;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #8224e3;
        box-shadow: 0 0 0 0.2rem rgba(130, 36, 227, 0.25);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #8224e3;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #8224e3;
        border-color: #7223d0;
        color: white;
    }

</style>
@endpush

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label required-field">@lang('Country')</label>
        <select required name="country_id" class="form-select select2-single" id="country_id">
            <option value="">@lang('Select Country')</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}"
                    {{ old('country_id', $selectedCountry) == $country->id ? 'selected' : '' }}>
                    {{ $country->geolang($country->name, 'country') }}
                </option>
            @endforeach
        </select>
        <div class="text-danger mt-1 small">{{ $errors->first('country') }}</div>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label required-field">@lang('State / Province / Division')</label>
        <select required name="state_id" class="form-select select2-single" id="state_id">
            <option value="">@lang('Select State / Province / Division')</option>
        </select>
        <div class="text-danger mt-1 small">{{ $errors->first('state') }}</div>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label required-field">@lang('City')</label>
        <select required name="city_id" class="form-select select2-single" id="city_id">
            <option value="">@lang('Select City')</option>
        </select>
        <div class="text-danger mt-1 small">{{ $errors->first('city') }}</div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function () {
        console.log('location selector loaded');

        const $countrySelect = $('#country_id');
        const $stateSelect = $('#state_id');
        const $citySelect = $('#city_id');

        const selectedCountry = "{{ $selectedCountry }}";
        const selectedState = "{{ $selectedState }}";
        const selectedCity = "{{ $selectedCity }}";

        function loadStates(countryId, selected = null) {
            $stateSelect.html(`<option value="">@lang('Loading...')</option>`);
            $citySelect.html(`<option value="">@lang('Select City')</option>`);

            $.ajax({
                url: `/api/geo-states/${countryId}`,
                method: 'GET',
                success: function (data) {
                    $stateSelect.html(`<option value="">@lang('Select State / Province / Division')</option>`);

                    $.each(data, function (index, state) {
                        const selectedAttr = (selected == state.id) ? 'selected' : '';
                        $stateSelect.append(`<option value="${state.id}" ${selectedAttr}>${state.name}</option>`);
                    });

                    if (selectedState && countryId == selectedCountry) {
                        loadCities(selectedState, selectedCity);
                    }
                },
                error: function () {
                    $stateSelect.html(`<option value="">@lang('Error loading states')</option>`);
                }
            });
        }

        function loadCities(stateId, selected = null) {
            $citySelect.html(`<option value="">@lang('Loading...')</option>`);

            $.ajax({
                url: `/api/geo-cities/${stateId}`,
                method: 'GET',
                success: function (data) {
                    $citySelect.html(`<option value="">@lang('Select City')</option>`);

                    $.each(data, function (index, city) {
                        const selectedAttr = (selected == city.id) ? 'selected' : '';
                        $citySelect.append(`<option value="${city.id}" ${selectedAttr}>${city.name}</option>`);
                    });
                },
                error: function () {
                    $citySelect.html(`<option value="">@lang('Error loading cities')</option>`);
                }
            });
        }

        $countrySelect.on('change', function () {
            const countryId = $(this).val();
            if (countryId) loadStates(countryId);
        });

        $stateSelect.on('change', function () {
            const stateId = $(this).val();
            if (stateId) loadCities(stateId);
        });

        if (selectedCountry) {
            loadStates(selectedCountry, selectedState);
        }
    });
</script>
@endpush
