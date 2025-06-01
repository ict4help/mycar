@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Shops') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Shops')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    {!! Form::model($carshop, ['method' => 'PUT', 'route' => ['carshop.update', $carshop->id]]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carshop.update', $carshop->id) }}">
        @csrf
        @method('PUT') -->

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('shop_name', __('general.Car_Shop_Name'), ['class' => 'control-label']) !!}
                {!! Form::text('shop_name', null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Shop_Name')]) !!}
                <p class="help-block"></p>
                @if($errors->has('shop_name'))
                    <p class="help-block">
                        {{ $errors->first('shop_name') }}
                    </p>
                @endif
            </div>
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('locationname', __('general.Car_Location_Name'), ['class' => 'control-label']) !!}
                {!! Form::select('locationname', $locationname, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Location_Name_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('locationname'))
                    <p class="help-block">
                        {{ $errors->first('locationname') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
        {!! Form::submit(__('general.Update'), ['class' => 'btn btn-success']) !!}
        <a href="{{ route('carshop.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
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