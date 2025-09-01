@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Garage')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('cargarage.update', $cargarage->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carName">{{ __('general.Car_Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ old('name', $cargarage->name ?? '') }}" id="carName" class="form-control" aria-label="carName" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carVIN">{{ __('general.Car_VIN') }}</label>
                <input type="text" name="carvin" maxlength="45" value="{{ old('carvin', $cargarage->carvin ?? '') }}" id="carVIN" class="form-control" aria-label="carVIN" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carYear">{{ __('general.Car_Year') }}</label>
                <input type="number" name="caryear" min="0" max="{{date('Y')}}" value="{{ old('caryear', $cargarage->caryear ?? '') }}" id="carYear" class="form-control" aria-label="carYear" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carPurchaseDate">{{ __('general.Car_Purchased_Date') }}</label>
                <input type="date" name="carpurchasedate" value="{{ old('carpurchasedate', $cargarage->carpurchasedate ?? '') }}" id="carPurchaseDate" class="form-control" aria-label="carPurchaseDate" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="cargarageOdometer">{{ __('general.Car_Odometer') }}</label>
                <input type="number" name="cargarageodometer" min="0" max="999999999" value="{{ old('cargarageodometer', $cargarage->cargarageodometer ?? '') }}" id="cargarageOdometer" class="form-control" aria-label="cargarageOdometer" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carodometerType">{{ __('general.Car_Odometer_Type') }}</label>
                <select class="form-select" name="carodometertype" id="carodometerType" aria-label="carodometerType" required>
                    @foreach($carodometertypes as $carodometertype)
                        <option value="{{ $carodometertype->id }}"
                            @if($carodometertype->id == $cargarage->carOdometerType['id']) selected @endif>
                            {{ $carodometertype->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carpurchasePrice">{{ __('general.Car_Purchased_Price') }}</label>
                <input type="number" name="carpurchaseprice" min="0" max="999999999" value="{{ old('carpurchaseprice', $cargarage->carpurchaseprice ?? '') }}" id="carpurchasePrice" class="form-control" aria-label="carpurchasePrice" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="currencyType">{{ __('general.Currency') }}</label>
                <select class="form-select" name="currency" id="currencyType" aria-label="currencyType" required>
                    @foreach($currencies as $currency)
                        <option value="{{ $currency->id }}"
                            @if($currency->id == $cargarage->carCurrencyType['id']) selected @endif>
                            {{ $currency->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="fuelType">{{ __('general.Car_Fuel_Type') }}</label>
                <select class="form-select" name="carfueltype" id="fuelType" aria-label="fuelType" required>
                    @foreach($carfueltypes as $carfueltype)
                        <option value="{{ $carfueltype->id }}"
                            @if($carfueltype->id == $cargarage->carCurrencyType['id']) selected @endif>
                            {{ $carfueltype->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carfuelUnit">{{ __('general.Car_Fuel_Unit') }}</label>
                <select class="form-select" name="carfuelunit" id="carfuelUnit" aria-label="carfuelUnit" required>
                    @foreach($carfuelunits as $carfuelunit)
                        <option value="{{ $carfuelunit->id }}"
                            @if($carfuelunit->id == $cargarage->carFuelUnit['id']) selected @endif>
                            {{ $carfuelunit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="cartankCapacity">{{ __('general.Car_Tank_Capacity') }}</label>
                <input type="number" name="cartankcapacity" min="0" max="9999" value="{{ old('cartankcapacity', $cargarage->cartankcapacity ?? '') }}" id="cartankCapacity" class="form-control" aria-label="cartankCapacity" required>
            </div>

            <div class="col-sm-5 mb-4">
                <label class="input-group mb-1" for="carPicture">{{ __('general.Car_Picture') }}</label>
                <input type="file" name="carpicture" accept=".jpg,.jpeg,.png" value="{{ old('carpicture', $cargarage->carpicture ?? '') }}" id="carPicture" class="form-control" aria-label="carPicture">
            </div>

            <div class="col-sm-5 mb-4">
                <label class="input-group mb-1" for="carDocument">{{ __('general.Car_Document') }}</label>
                <input type="file" name="cardocument" accept=".txt,.pdf" value="{{ old('cardocument', $cargarage->cardocument ?? '') }}" id="carDocument" class="form-control" aria-label="carDocument">
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="carNote">{{ __('general.Car_Note') }}</label>
                <textarea type="textarea" name="carnote" id="carNote" class="form-control" aria-label="carNote" placeholder="" rows="5">{{ old('carnote', $cargarage->carnote ?? '') }}</textarea>
            </div>
        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('cargarage.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>
@stop