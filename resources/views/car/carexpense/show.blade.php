@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Expenses') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Car_Expenses')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Name') }}</th>
        <td><!-- {{ $carexpense->carid }} -->{!! $carexpense->carGarage['carname'] ?? ''!!}</td></tr>
        <!-- <tr><th>{{__('general.Car_Model') }}</th>
        <td>{!! $carexpense->carmodel !!}</td></tr> -->
        <tr><th>{{__('general.Car_Shop_Name') }}</th>
        <td><!-- {!! $carexpense->shopname !!} -->{!! $carexpense->carShop['shop_name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Expense_Date') }}</th>
        <td>{!! $carexpense->shopdate !!}</td></tr>
        <!-- <tr><th>{{__('general.Car_Expense_Location') }}</th>
        <td>{!! $carexpense->shoplocation !!}</td></tr> -->
        <tr><th>{{__('general.Car_Km') }}</th>
        <td>{!! $carexpense->carodometer !!}</td></tr>
        <tr><th>{{__('general.Car_Km_Type') }}</th>
        <td><!-- {!! $carexpense->carodometertype !!} -->{!! $carexpense->carOdometerType['car_odometer_types_name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Expense_Type') }}</th>
        <td><!-- {!! $carexpense->expensestype !!} -->{!! $carexpense->carExpenseType['expensestypename'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Currency') }}</th>
        <td><!-- {!! $carexpense->currency !!} -->{!! $carexpense->carCurrency['currencyname'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Expense_Cost') }}</th>
        <td>{!! $carexpense->expensescost !!}</td></tr>
        <tr><th>{{__('general.Car_Expense_Note') }}</th>
        <td>{!! $carexpense->expensesnote !!}</td></tr>

    </table>

    <a href="{{ route('carexpense.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop