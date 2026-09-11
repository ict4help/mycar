@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Shops') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-shop"></i> {{ __('general.Car_Shops')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('carshop.store') }}">
        @csrf

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="shopName">{{ __('general.Car_Shop_Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="shopName" class="form-control" aria-label="shopName" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="locationName">{{ __('general.Car_Location_Name') }}</label>
                <div class="mb-4 input-group">
                    <select class="form-select" name="locationname" id="locationName" aria-label="locationName" required>
                        <option value="" disabled selected>{{ __('general.Select') }}</option>
                        @foreach($locationnames as $locationname) <option value="{{ $locationname->id }}">{{ $locationname->name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carLocationModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>
        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('carshop.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>
    @include('car.carlocation.carlocation_modal')
</div>
@stop