@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Expenses') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Expenses')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    {!! Form::model($carexpense, ['method' => 'PUT', 'route' => ['carexpense.update', $carexpense->id]]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carexpense.update', $carexpense->id) }}">
        @csrf
        @method('PUT') -->

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('carid', __('general.Car_Name'), ['class' => 'control-label']) !!}
                {!! Form::select('carid', $carid, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Name_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carid'))
                    <p class="help-block">
                        {{ $errors->first('carid') }}
                    </p>
                @endif
            </div>
            
            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('shopname', __('general.Car_Shop_Name'), ['class' => 'control-label']) !!}
                {!! Form::select('shopname', $shopname, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Shop_Name_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('shopname'))
                    <p class="help-block">
                        {{ $errors->first('shopname') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('shopdate', __('general.Car_Expense_Date'), ['class' => 'control-label']) !!}
                {!! Form::date('shopdate', old('shopdate'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('shopdate'))
                    <p class="help-block">
                        {{ $errors->first('shopdate') }}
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
                {!! Form::label('carodometertype1', __('general.Car_Km_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('carodometertype', $carodometertype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('carodometertype'))
                    <p class="help-block">
                        {{ $errors->first('carodometertype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('expensescost', __('general.Car_Expense_Cost'), ['class' => 'control-label']) !!}
                <!-- {!! Form::number('expensescost', old('expensescost'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!} -->
                <input type="number" step="any" min="0" name="expensescost" value="{{$carexpense->expensescost}}" id="expensesCost" class="form-control" aria-label="expensesCost" required>
                <p class="help-block"></p>
                @if($errors->has('expensescost'))
                    <p class="help-block">
                        {{ $errors->first('expensescost') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('expensestype', __('general.Car_Expense_Type'), ['class' => 'control-label']) !!}
                {!! Form::select('expensestype', $expensestype, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Car_Expense_Type_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('expensestype'))
                    <p class="help-block">
                        {{ $errors->first('expensestype') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('currency', __('general.Currency'), ['class' => 'control-label']) !!}
                {!! Form::select('currency', $currency, null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('currency'))
                    <p class="help-block">
                        {{ $errors->first('currency') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-12 mb-4 form-group">
                {!! Form::label('expensesnote', __('general.Car_Expense_Note'), ['class' => 'control-label']) !!}
                {!! Form::textarea('expensesnote', old('expensesnote'), ['class' => 'form-control', 'required' => 'true', 'placeholder' => '', 'rows' => 6, 'cols' => 1]) !!}
                <p class="help-block"></p>
                @if($errors->has('expensesnote'))
                    <p class="help-block">
                        {{ $errors->first('expensesnote') }}
                    </p>
                @endif
            </div>
        </div>
    </div>

        {!! Form::submit( __('general.Update'), ['class' => 'btn btn-success']) !!}
        <a href="{{ route('carexpense.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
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