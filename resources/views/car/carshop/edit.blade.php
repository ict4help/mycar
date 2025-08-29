@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Shops') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Shops')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('carshop.update', $carshop->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="shopName">{{ __('general.Car_Shop_Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ old('name', $carshop->name ?? '') }}" id="shopName" class="form-control" aria-label="shopName" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="locationName">{{ __('general.Car_Location_Name') }}</label>
                <select class="form-select" name="locationname" id="locationName" aria-label="locationName" required>
                    @foreach($locationnames as $locationname)
                        <option value="{{ $locationname->id }}"
                            @if($locationname->id == $carshop->shopLocation['id']) selected @endif>
                            {{ $locationname->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('carshop.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>
@stop