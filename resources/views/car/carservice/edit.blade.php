@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Service') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Service')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    {!! Form::model($carservice, ['method' => 'PUT', 'route' => ['carservice.update', $carservice->id]]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carservice.update', $carservice->id) }}">
        @csrf
        @method('PUT') -->
        
    <div class="text-start">            
        <div class="row">
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carid', __('general.Car_Name'), ['class' => 'control-label']) !!}
                {!! Form::select('carid', $carid, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carid'))
                    <p class="help-block">
                        {{ $errors->first('carid') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('servicename', __('general.Car_Shop_Name'), ['class' => 'control-label']) !!}
                {!! Form::select('servicename', $servicename, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('shopname'))
                    <p class="help-block">
                        {{ $errors->first('servicename') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('servicedate', __('general.Car_Expense_Date'), ['class' => 'control-label']) !!}
                {!! Form::date('servicedate', old('servicedate'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('servicedate'))
                    <p class="help-block">
                        {{ $errors->first('servicedate') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carodometer', __('general.Car_Km'), ['class' => 'control-label']) !!}
                {!! Form::number('carodometer', old('carodometer'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('carodometer'))
                    <p class="help-block">
                        {{ $errors->first('carodometer') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carodometertype', __('general.Car_Odometer_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('carodometertype', $carodometertype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carodometertype'))
                    <p class="help-block">
                        {{ $errors->first('carodometertype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('servicetype', __('general.Car_Service_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('servicetype', $servicetype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('servicetype'))
                    <p class="help-block">
                        {{ $errors->first('servicetype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('servicecost', __('general.Car_Service_Cost'), ['class' => 'control-label']) !!}
                <!-- {!! Form::number('servicecost', old('servicecost'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!} -->
                <input type="number" step="any" min="0" name="servicecost" value="{{$carservice->servicecost}}" id="serviceCost" class="form-control" aria-label="serviceCost" required>
                <p class="help-block"></p>
                @if($errors->has('servicecost'))
                    <p class="help-block">
                        {{ $errors->first('servicecost') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('currency', __('general.Currency'), ['class' => 'control-label']) !!}
                {!! Form::select('currency', $currency, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('currency'))
                    <p class="help-block">
                        {{ $errors->first('currency') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-12 mb-4 form-group">
                {!! Form::label('servicenote', __('general.Car_Service_Note'), ['class' => 'control-label']) !!}
                {!! Form::textarea('servicenote', old('servicenote'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '', 'rows' => 6, 'cols' => 1]) !!}
                <p class="help-block"></p>
                @if($errors->has('servicenote'))
                    <p class="help-block">
                        {{ $errors->first('servicenote') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
        {!! Form::submit( __('general.Update'), ['class' => 'btn btn-success']) !!}
        <a href="{{ route('carservice.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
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