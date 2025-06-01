@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Locations') }}</title>

<div class="text-center text-secondary fs-4">{{ __('general.Car_Locations') }} | {{ __('general.View') }}</div><br>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Location_Name') }}</th>
        <td>{{ $carlocation->location_name }}</td></tr>
    </table>

    <a href="{{ route('carlocation.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop