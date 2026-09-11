@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('content')

<title>{{ __('general.Car_Service') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-gear"></i> {{ __('general.Car_Service')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('carservice.update', $carservice->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">  
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carID">{{ __('general.Car_Name') }}</label>
                <select class="form-select" name="carid" id="carID" aria-label="carID" required>
                    @foreach($carids as $carid)
                        <option value="{{ $carid->id }}"
                            @if($carid->id == $carservice->carGarage['id']) selected @endif>
                            {{ $carid->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="shopName">{{ __('general.Car_Shop_Name') }}</label>
                <div class="mb-4 input-group">
                    <select class="form-select" name="shopname" id="shopName" aria-label="shopName" required>
                        @foreach($shopnames as $shopname)
                            <option value="{{ $shopname->id }}"
                                @if($shopname->id == $carservice->carShop['id']) selected @endif>
                                {{ $shopname->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carShopModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="serviceType">{{ __('general.Car_Service_Type') }}</label>
                <div class="mb-4 input-group">
                    <select class="form-select" name="servicetype" id="serviceType" aria-label="serviceType" required>
                        @foreach($servicetypes as $servicetype)
                            <option value="{{ $servicetype->id }}"
                                @if($servicetype->id == $carservice->carServiceType['id']) selected @endif>
                                {{ $servicetype->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carServiceTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="serviceDate">{{ __('general.Car_Service_Date') }}</label>
                <input type="date" name="servicedate" value="{{ Carbon::parse($carservice->servicedate)->format('Y-m-d')}}" id="serviceDate" class="form-control" aria-label="serviceDate" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="expireDate">{{ __('general.Car_Service_Expire') }}</label>
                <input type="date" name="expiredate"  value="{{ Carbon::parse($carservice->expiredate)->format('Y-m-d')}}" id="expireDate" class="form-control" aria-label="expireDate" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carOdometer">{{ __('general.Car_Odometer') }}</label>
                <input type="number" name="carodometer" min="0" value="{{ old('carodometer', $carservice->carodometer ?? '') }}" id="carOdometer" class="form-control" aria-label="carOdometer" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carodometerType">{{ __('general.Car_Odometer_Type') }}</label>
                <div class="mb-4 input-group">
                    <select class="form-select" name="carodometertype" id="carodometerType" aria-label="carodometerType" required>
                        @foreach($carodometertypes as $carodometertype)
                            <option value="{{ $carodometertype->id }}"
                                @if($carodometertype->id == $carservice->carOdometerType['id']) selected @endif>
                                {{ $carodometertype->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carOdometerTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>            

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="serviceCost">{{ __('general.Car_Service_Cost') }}</label>
                <input type="number" name="servicecost" step="0.01" min="0" value="{{ old('servicecost', $carservice->servicecost ?? '') }}" id="serviceCost" class="form-control" aria-label="serviceCost" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="currencyType">{{ __('general.Currency') }}</label>
                <div class="mb-4 input-group">
                    <select class="form-select" name="currency" id="currencyType" aria-label="currencyType" required>
                        @foreach($currencies as $currency)
                            <option value="{{ $currency->id }}"
                                @if($currency->id == $carservice->carCurrency['id']) selected @endif>
                                {{ $currency->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carCurrencyTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="serviceNote">{{ __('general.Car_Service_Note') }}</label>
                <textarea type="textarea" name="servicenote" id="serviceNote" class="form-control" aria-label="serviceNote" placeholder="" rows="5">{{ old('servicenote', $carservice->servicenote ?? '') }}</textarea>
            </div>
        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('carservice.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>
    @include('car.carshop.carshop_modal')
    @include('car.carlocation.carlocation_modal')
    @include('car.carservicetype.carservicetype_modal')
    @include('car.cargarage.odometertype_modal')
    @include('car.cargarage.currencytype_modal')
</div>
@stop