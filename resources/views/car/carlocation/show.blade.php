@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Locations') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Locations')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Location_Name') }}</th>
        <td>{{ $carlocation->location_name }}</td></tr>
    </table>

    <a href="{{ route('carlocation.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop