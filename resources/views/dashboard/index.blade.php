@extends('layouts.app')

@section('content')

@php 
use App\Models\CarDoc;
@endphp

<title>{{ __('general.Dashboard') }}</title>

<div class="text-left fs-5" style="margin-left: 90px;"><i class="bi bi-house-door-fill"></i> {{ __('general.Dashboard') }}</h2><div class="float-end">{{ date('Y-m-d')}}</div><hr></div>

@if(Auth::user()->role == 'User' AND Auth::user()->status == 'Enabled')
<div class="container p-3 ms-2">
    <div class="row justify-content-sm-center mb-3 text-center">
        <div class="col-md-4">
            <h2>{{ __('general.You_Bought_At') }}</h2>
            <div id="odometerGarage" class="odometer odometer-wrapper">000000</div>
        </div>
        <div class="col-md-4">
            <h2>{{ __('general.Last_Service_At') }}</h2>
            <div id="odometerService" class="odometer odometer-wrapper">000000</div>
        </div>      
        <div class="col-md-4">
            <h2>{{ __('general.Last_Expense_At') }}</h2>
            <div id="odometerExpense" class="odometer odometer-wrapper">000000</div>
        </div>      
    </div>
</div>

<div class="container">
    <div class="row justify-content-sm-center mb-4">
        <div class="col-md-12 mb-4">
            @if (count($myDefaultCars) > 0)
                @foreach ($myDefaultCars as $cargarage)
                @php
                    $carpath = CarDoc::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpath');
                    $carpicture = CarDoc::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpicture');
                @endphp
                <img src="{{ route('getCar', $carpath . '/' . $carpicture) }}" class="card-img-top rounded" alt="My Favourite Car"></img>
                @endforeach
            @else
            @endif
        </div>
    </div>

    <div class="row justify-content-sm-center mb-4">
        @if ($fuelConsumption)
            <div class="col-md-12 mb-4">
                @include('dashboard.car_consumption_top')
            </div>
                @include('dashboard.car_consumption_bottom')
        @else
            <div class="alert alert-info shadow-sm">
                <i class="bi bi-exclamation-diamond"></i>
                {{ __('general.No_Fuel_Record_Small') }}
                <br>
                <small>{{ __('general.No_Fuel_Record_Small') }}</b></small>
            </div>
        @endif
    </div>

    <div class="row justify-content-sm-center mb-4">
        @include('dashboard.car_chart')
    </div>

    <div class="row justify-content-sm-center mb-4">
        @include('dashboard.car_model')
    </div>

    <div class="row justify-content-sm-center mb-4">
        @include('dashboard.car_categories')
    </div>
</div>
@elseif(Auth::user()->role == 'Admin')
    <div class="container">
        <div class="text-center text-secondary fs-6">
            <div class="fs-5 mb-4">
                Welcome to MyCar!
            </div>
            <p>You logged as Admin.</p>
            </n>Please, check the Menu and take care the Application!
        </div>
    </div>
@else
    <div class="container">
        <div class="text-center text-secondary fs-6">
            <div class="fs-5 mb-4">
                Welcome to MyCar!
            </div>
            <p>Your account is Disabled, but wait for an Admin to change the status.</p>
            </n>You'll be notified by email when the account is ready for use
        </div>
    </div>
@endif
@endsection

@if(Auth::user()->status == 'Enabled')
    @section('javascript')

    <script type="text/javascript"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

    <script type="text/javascript">
    const ctx = document.getElementById('myChart');
    var labels =  {{ Js::from($labels) }};
    var users =  {{ Js::from($data) }};

    new Chart(ctx, {
        type: 'doughnut',
        data: {
        labels: labels,
        datasets: [{
            label: '# Cars',
            data: users,
            borderWidth: 1
            }]
        },
        options: {
            /*scales: {
            y: {
            beginAtZero: true
            }
            }*/
        }
    });
    </script>

    <script type="text/javascript">
    const ctx1 = document.getElementById('myChart1');
    var labels1 =  {{ Js::from($labels1) }};
    var data1 =  {{ Js::from($data1) }};

    new Chart(ctx1, {
        type: 'doughnut',
        data: {
        labels: labels1,
        datasets: [{
            label: '# Cars',
            data: data1,
            borderWidth: 1
            }]
        },
        options: {
            /*scales: {
            y: {
            beginAtZero: true
            }
            }*/
            }
        });
    </script>

    <script type="text/javascript">
    const ctx2 = document.getElementById('myChart2');
    var labels2 =  {{ Js::from($labels2) }};
    var data2 =  {{ Js::from($data2) }};

    new Chart(ctx2, {
        type: 'doughnut',
        data: {
        labels: labels2,
        datasets: [{
            label: '# Cars',
            data: data2,
            borderWidth: 1
            }]
        },
        options: {
            /*scales: {
            y: {
            beginAtZero: true
            }
            }*/
            }
        });
    </script>

    <!-- Car Service Odometer -->
    <!-- Odometer CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/odometer/themes/odometer-theme-default.css"> -->
    <style>
    /*@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap');*/

    /* latin */
    @font-face {
        font-family: 'Orbitron';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: url(https://fonts.gstatic.com/s/orbitron/v34/yMJMMIlzdpvBhQQL_SC3X9yhF25-T1ny_CmBoWgz.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    body {
        background-color: #111;
        color: #eee;
        font-family: 'Orbitron', sans-serif;
    }

    .odometer {
        font-family: 'Orbitron', sans-serif;
        font-size: 70px;
        color: #00ffcc;
        text-shadow: 0 0 5px #00ffee, 0 0 10px #00ffee, 0 0 20px #00ffee;
        background: #000;
        border-radius: 12px;
        padding: 20px 10px;
        display: inline-block;
        margin: 40px auto;
        box-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }

    .odometer-wrapper {
        text-align: center;
        /*margin-top: 50px;*/
    }

    h2 {
        /*text-align: left;*/
        color: #00ffee;
        font-weight: normal;
    }
    </style>

    <!-- <script src="https://cdn.jsdelivr.net/npm/odometer/odometer.min.js"></script> -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    document.getElementById('odometerGarage').innerText = {{ $odometerGarage }};
    document.getElementById('odometerService').innerText = {{ $odometerService }};
    document.getElementById('odometerExpense').innerText = {{ $odometerExpense }};
    });
    </script>

    @endsection

    @section('javascripts')
        @include('dashboard.expenses_last_months')
        @include('dashboard.odometer_last_months')
    @endsection
@else
@endif

