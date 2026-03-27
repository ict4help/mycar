@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Service') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Service')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Name') }}</th>
        <td><!-- {{ $carservice->carid }} -->{!! $carservice->carGarage['name'] ?? ''!!}</td></tr>
        <!-- <tr><th>{{__('general.Car_Model') }}</th>
        <td>{!! $carservice->carmodel !!}</td></tr> -->
        <tr><th>{{__('general.Car_Shop_Name') }}</th>
        <td><!-- {!! $carservice->name !!} -->{!! $carservice->carShop['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Service_Type_Short') }}</th>
        <td><!-- {!! $carservice->servicetype !!} -->{!! $carservice->carServiceType['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Service_Date') }}</th>
        <td>{!! $carservice->servicedate !!}</td></tr>
        <tr><th>{{__('general.Car_Service_Expire') }}</th>
        <td>{!! $carservice->expiredate !!}</td></tr>
        <!-- <tr><th>{{__('general.Car_Service_Location') }}</th>
        <td>{!! $carservice->servicelocation !!}</td></tr> -->
        <tr><th>{{__('general.Car_Odometer') }}</th>
        <td>{!! $carservice->carodometer !!}</td></tr>
        <tr><th>{{__('general.Car_Odometer_Type') }}</th>
        <td><!-- {!! $carservice->carodometertype !!} -->{!! $carservice->carOdometerType['name'] ?? ''!!}</td></tr>        
        <tr><th>{{__('general.Currency') }}</th>
        <td><!-- {!! $carservice->currency !!} -->{!! $carservice->carCurrency['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Service_Cost') }}</th>
        <td>{!! $carservice->servicecost !!}</td></tr>
        <tr><th>{{__('general.Car_Service_Note') }}</th>
        <td>{!! $carservice->servicenote !!}</td></tr>
        <tr><th>{{__('general.Created_By') }}</th>
        <td>{!! $carservice->carServiceUserName['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Updated_By') }}</th>
        <td>{!! $carservice->carServiceUpdatedUserName['name'] ?? ''!!}</td></tr>

    </table>

    <a href="{{ route('carservice.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop