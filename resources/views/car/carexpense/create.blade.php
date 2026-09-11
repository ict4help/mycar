@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Expenses') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-basket-fill"></i> {{ __('general.Car_Expenses')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('carexpense.store') }}">
        @csrf

        <div class="text-start">
            <div class="row">
                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="carID">{{ __('general.Car_Name') }}</label>
                    <select class="form-select" name="carid" id="carID" aria-label="carID" required>
                        <option value="" disabled selected>{{ __('general.Select') }}</option>
                        @foreach($carids as $carid) <option value="{{ $carid->id }}">{{ $carid->name }}</option>@endforeach
                    </select>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="shopName">{{ __('general.Car_Shop_Name') }}</label>
                    <div class="mb-4 input-group">
                        <select class="form-select" name="shopname" id="shopName" aria-label="shopName" required>
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($shopnames as $shopname) <option value="{{ $shopname->id }}">{{ $shopname->name }}</option>@endforeach
                        </select>
                        <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carShopModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="shopDate">{{ __('general.Car_Expense_Date') }}</label>
                    <input type="date" name="shopdate" value="{{ old('shopdate') }}" id="shopDate" class="form-control" aria-label="shopDate" required>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="carOdometer">{{ __('general.Car_Odometer') }}</label>
                    <input type="number" name="carodometer" min="0" value="{{ old('carodometer') }}" id="carOdometer" class="form-control" aria-label="carOdometer" required>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="carodometerType">{{ __('general.Car_Odometer_Type') }}</label>
                    <div class="mb-4 input-group">
                        <select class="form-select" name="carodometertype" id="carodometerType" aria-label="carodometerType" required>
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($carodometertypes as $carodometertype) <option value="{{ $carodometertype->id }}">{{ $carodometertype->name }}</option>@endforeach
                        </select>
                        <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carOdometerTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                    </div>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="expensesType">{{ __('general.Car_Expense_Type') }}</label>
                    <div class="mb-4 input-group">
                        <select class="form-select" name="expensestype" id="expensesType" aria-label="expensesType" required>
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($expensestypes as $expensestype) <option value="{{ $expensestype->id }}">{{ $expensestype->name }}</option>@endforeach
                        </select>
                        <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carExpenseTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                    </div>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="expensesTypeQTY">{{ __('general.Car_Expense_QTY') }}</label>
                    <input type="number" name="expensesqty" step="0.01" min="0" value="{{ old('expensesqty') }}" id="expensesTypeQTY" class="form-control" aria-label="expensesTypeQTY" required>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="tankFull">{{ __('general.Car_Expense_TankFull') }}</label>
                    <select class="form-select" name="tankfull" value="{{ old('tankfull') }}" id="tankFull" aria-label="tankFull" required>
                        <option value="" disabled selected>{{ __('Select an option...') }}</option>
                        <option value="YES">{{ __('general.YES') }}</option>
                        <option value="NO">{{ __('general.NO') }}</option>
                    </select>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="expensesCost">{{ __('general.Car_Expense_Cost') }}</label>
                    <input type="number" name="expensescost" step="0.01" min="0" value="{{ old('expensescost') }}" id="expensesCost" class="form-control" aria-label="expensesCost" required>
                </div>                

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="carCurrency">{{ __('general.Currency') }}</label>
                    <div class="mb-4 input-group">
                        <select class="form-select" name="currency" id="carCurrency" aria-label="carCurrency" required>
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($currencies as $currency) <option value="{{ $currency->id }}">{{ $currency->name }}</option>@endforeach
                        </select>
                        <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carCurrencyTypeModal"><i class="bi bi-plus-lg"></i></a></span>
                    </div>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="expensesNote">{{ __('general.Note') }}</label>
                    <textarea type="textarea" name="expensesnote" id="expensesNote" class="form-control" aria-label="expensesNote" placeholder="" rows="5"></textarea>
                </div>
            </div>
        </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('carexpense.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>
    @include('car.carshop.carshop_modal')
    @include('car.carlocation.carlocation_modal')
    @include('car.cargarage.odometertype_modal')
    @include('car.carexpensetype.carexpensetype_modal')
    @include('car.cargarage.currencytype_modal')
</div>
@stop