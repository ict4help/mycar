@extends('layouts.app')

@section('content')

<title>{{ __('general.Types') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Types')}}</b>
        </div><hr>
        
        <div class="row justify-content-sm-center">
            @include('car.type.carcurrencytype_include')
            @include('car.type.carexpensetype_include')
            @include('car.type.carservicetype_include')
            @include('car.type.carodometertype_include')
            @include('car.type.carfueltype_include')
            @include('car.type.carfuelunit_include')
        </div>
    </div>

</div>

@stop