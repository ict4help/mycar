@extends('layouts.app')

@section('content')

<title>{{ __('general.Alerts') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Alerts')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('cronjob.update', $cronjob->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">  
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carID">{{ __('general.Car_Name') }}</label>
                <select class="form-select" name="car_id" id="carID" aria-label="carID" required>
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}"
                            @if($car->id == $cronjob->car['id']) selected @endif>
                            {{ $car->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="carServiceType">{{ __('general.Car_Service_Type') }}</label>
                <select class="form-select" name="servicetype_id" id="carServiceType" aria-label="carServiceType" required>
                    @foreach($serviceTypes as $serviceType)
                        <option value="{{ $serviceType->id }}"
                            @if($serviceType->id == $cronjob->serviceType['id']) selected @endif>
                            {{ $serviceType->name }}
                        </option>
                    @endforeach
                </select>
            </div>            

            <div class="col-sm-4 mb-4">
                <label>Period</label>
                <select class="form-select" name="status" id="alertPeriod" aria-label="alertPeriod" required>
                    @php
                        $periods = ['Daily', 'Monthly', 'Yearly'];
                    @endphp
                    @foreach ($periods as $period)
                        <option value="{{ $period }}" {{ $cronjob->period === $period ? 'selected' : '' }}>
                            {{ $period }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="alertInterval">{{ __('general.Interval') }}</label>
                <input type="number" name="interval" step="1" min="0" max="365" value="{{ old('interval', $cronjob->interval ?? '') }}" id="alertInterval" class="form-control" aria-label="alertInterval" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="remindBeforeDays">{{ __('general.Remindbefore_Days') }}</label>
                <input type="number" name="remindbefore_days" step="1" min="0" max="31" value="{{ old('remindbefore_days', $cronjob->remindbefore_days ?? '') }}" id="remindBeforeDays" class="form-control" aria-label="remindBeforeDays" required>
            </div>

            <input type="text" hidden name="updated_by" value="{{Auth::user()->id}}">

        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('cronjob.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>
@stop