@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Locations') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Locations')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('carlocation.update', $carlocation->id) }}">
        @csrf
        @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="locationName">{{ __('general.Car_Location_Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ old('name', $carlocation->name ?? '') }}" id="locationName" class="form-control" aria-label="locationName" required>
            </div>
        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('carlocation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>
@stop

@section('javascript')
    @parent
    <script>
        $('.date').datepicker({
            autoclose: true,
            dateFormat: "{{ config('app.date_format') }}"
        });
    </script>    
@stop