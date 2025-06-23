@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Garage')}} | {{ __('general.Create') }}</b>
        </div><hr>

    {!! Form::open(['method' => 'POST', 'route' => ['cargarage.store'], 'files' => true,]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('cargarage.store') }}">
        @csrf -->

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carname', __('general.Car_Name'), ['class' => 'control-label']) !!}
                {!! Form::text('carname', old('carname'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('carname'))
                    <p class="help-block">
                        {{ $errors->first('carname') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carvin', __('general.Car_VIN'), ['class' => 'control-label']) !!}
                {!! Form::text('carvin', old('carvin'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('carvin'))
                    <p class="help-block">
                        {{ $errors->first('carvin') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('caryear', __('general.Car_Year'), ['class' => 'control-label']) !!}
                {!! Form::date('caryear', old('caryear'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('caryear'))
                    <p class="help-block">
                        {{ $errors->first('caryear') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carpurchasedate', __('general.Car_Purchased_Date'), ['class' => 'control-label']) !!}
                {!! Form::date('carpurchasedate', old('carpurchasedate'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('carpurchasedate'))
                    <p class="help-block">
                        {{ $errors->first('carpurchasedate') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('cargarageodometer', __('general.Car_Km'), ['class' => 'control-label']) !!}
                {!! Form::number('cargarageodometer', old('cargarageodometer'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('cargarageodometer'))
                    <p class="help-block">
                        {{ $errors->first('cargarageodometer') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carodometertype', __('general.Car_Km_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('carodometertype', $carodometertype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carodometertype'))
                    <p class="help-block">
                        {{ $errors->first('carodometertype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carpurchaseprice', __('general.Car_Purchased_Price'), ['class' => 'control-label']) !!}
                {!! Form::number('carpurchaseprice', old('carpurchaseprice'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('carpurchaseprice'))
                    <p class="help-block">
                        {{ $errors->first('carpurchaseprice') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('currency1', __('general.Currency'), ['class' => 'control-label']) !!}
                {!! Form::select('currency', $currency, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('currency'))
                    <p class="help-block">
                        {{ $errors->first('currency') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carfueltype1', __('general.Car_Fuel_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('carfueltype', $carfueltype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carfueltype'))
                    <p class="help-block">
                        {{ $errors->first('carfueltype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carfuelunit1', __('general.Car_Fuel_Unit'), ['class' => 'control-label']) !!}
                {!! Form::select('carfuelunit', $carfuelunit, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carfuelunit'))
                    <p class="help-block">
                        {{ $errors->first('carfuelunit') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('cartankcapacity', __('general.Car_Tank_Capacity'), ['class' => 'control-label']) !!}
                {!! Form::number('cartankcapacity', old('cartankcapacity'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('cartankcapacity'))
                    <p class="help-block">
                        {{ $errors->first('cartankcapacity') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carpicture', __('general.Car_Picture'), ['class' => 'control-label']) !!}
                {!! Form::file('carpicture', ['class' => 'form-control']) !!}
                {!! Form::hidden('file_max_size', 5) !!}
                <p class="help-block"></p>
                @if($errors->has('carpicture'))
                    <p class="help-block">
                        {{ $errors->first('carpicture') }}
                    </p>
                @endif
            </div>

            <!-- <input type="file" name="carpicture" class="form-control"> -->
        
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('cardocument', __('general.Car_Document'), ['class' => 'control-label']) !!}
                {!! Form::file('cardocument', ['class' => 'form-control']) !!}
                {!! Form::hidden('file_max_size', 5) !!}
                <p class="help-block"></p>
                @if($errors->has('cardocument'))
                    <p class="help-block">
                        {{ $errors->first('cardocument') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-12 mb-4 form-group">
                {!! Form::label('carnote', __('general.Car_Note'), ['class' => 'control-label']) !!}
                {!! Form::textarea('carnote', old('carnote'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Note_Placeholder'), 'rows' => 6, 'cols' => 1]) !!}
                <p class="help-block"></p>
                @if($errors->has('carnote'))
                    <p class="help-block">
                        {{ $errors->first('carnote') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
        {!! Form::submit( __('general.Save'), ['class' => 'btn btn-success']) !!}
        <a href="{{ route('cargarage.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
    {!! Form::close() !!}
    <!-- </form> -->

</div>
@stop

@section('javascript')
    @parent
    <script>
        $('.date').datepicker({
            autoclose: true,
            dateFormat: "{{ config('app.date_format_js') }}"
        });
    </script>    
@stop