@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Shops') }}</title>

<div class="text-center text-secondary fs-4">{{ __('general.Car_Shops') }} | {{ __('general.View') }}</div><br>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped">
        <tr><th>{{ __('general.Car_Shop_Name') }}</th>
        <td>{{ $carshop->shop_name }}</td></tr>
        <tr><th>{{ __('general.Car_Location_Name') }}</th>
        <td>{{ $carshop->locationname }}</td></tr>
    </table>

    <a href="{{ route('carshop.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop