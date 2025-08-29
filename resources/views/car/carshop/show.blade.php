@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Shops') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-building-fill"></i> {{ __('general.Car_Shops')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped">
        <tr><th>{{ __('general.Car_Shop_Name') }}</th>
        <td>{{ $carshop->name }}</td></tr>
        <tr><th>{{ __('general.Car_Location_Name') }}</th>
        <td>{!! $carshop->shopLocation['name'] ?? ''!!}</td></tr>
    </table>

    <a href="{{ route('carshop.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop