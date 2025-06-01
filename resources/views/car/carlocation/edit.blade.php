@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Locations') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Locations')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    {!! Form::model($carlocation, ['method' => 'PUT', 'route' => ['carlocation.update', $carlocation->id]]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carlocation.update', $carlocation->id) }}">
        @csrf
        @method('PUT') -->

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4 form-group">
                {!! Form::label('location_name', __('general.Car_Location_Name'), ['class' => 'control-label']) !!}
                {!! Form::text('location_name', old('location_name'), ['class' => 'form-control', 'required' => 'true']) !!}
                <p class="help-block"></p>
                @if($errors->has('location_name'))
                    <p class="help-block">
                        {{ $errors->first('location_name') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
            {!! Form::submit(__('general.Update'), ['class' => 'btn btn-success']) !!}
            <a href="{{ route('carlocation.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
    {!! Form::close() !!}
    <!-- </form> -->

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