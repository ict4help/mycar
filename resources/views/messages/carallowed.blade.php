@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

<div class="card bg-dark text-white text-center p-2">
    <div class="mb-2" style="margin-left: 90px;">{{__('general.Car_Register_Allowed_Error')}}</div>

<!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
<a href="{{ url('/') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
</div>
@stop