@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

<div class="text-center text-secondary fs-4">{{ __('general.Car_Garage') }} | {{ __('general.View') }}</div><br>

<div class="container shadow-lg border p-4">
    
    <div class="card" style="auto">
        <img src="{{$picturepath}}"></img>
    </div>

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Name') }}</th>
        <td>{{ $cargarage->carname }}</td></tr>
        <!-- <tr><th>{{__('general.Car_Model') }}</th>
        <td>{!! $cargarage->carmodel !!}</td></tr> -->
        <tr><th>{{__('general.Car_Year') }}</th>
        <td>{!! $cargarage->caryear !!}</td></tr>
        <tr><th>{{__('general.Car_VIN') }}</th>
        <td>{!! $cargarage->carvin !!}</td></tr>
        <tr><th>{{__('general.Car_Km') }}</th>
        <td>{!! $cargarage->cargarageodometer !!}</td></tr>
        <tr><th>{{__('general.Car_Purchased_Date') }}</th>
        <td>{!! $cargarage->carpurchasedate !!}</td></tr>
        <tr><th>{{__('general.Car_Purchased_Price') }}</th>
        <td>{!! $cargarage->carpurchaseprice !!}</td></tr>
        <tr><th>{{__('general.Car_Fuel_Type') }}</th>
        <!-- <td>{!! $cargarage->carfueltype !!}</td></tr> -->
        <td>{!! $cargarage->CarFuelType['fueltypename'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Fuel_Unit') }}</th>
        <!-- <td>{!! $cargarage->carfuelunit !!}</td></tr> -->
        <td>{!! $cargarage->CarFuelUnit['fuelunitname'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Tank_Capacity') }}</th>
        <td>{!! $cargarage->cartankcapacity !!}</td></tr>
        <tr><th>{{__('general.Car_Image_Path') }}</th>
            <td><?php $i=0; ?>
                @foreach($carimgs as $key => $value)
                <?php $value1 = substr($value, -44); /*dd($value1);*/ $value2 = strpos($value1, '.png') || strpos($value1, '.jpg') || strpos($value1, '.jpeg') || strpos($value1, '.png'); /*dd($value2);*/ ?>
                    @if($value2 != false)

                        <a href="{{ route('getCarImage',[$value1]) }}" class="btn btn-sm btn-outline-info" target="blank"><img src="{{ route('getCarImage',[$value1]) }}" style="height: 3rem;" style="width: 3rem;"></img><!-- Link{!!++$i!!} --></a>
                        @else
                        @endif
                @endforeach
            </td>
        </tr>
        <tr><th>{{__('general.Car_Document_Path') }}</th>
            <td><?php $i=0; ?>
                @foreach($cardocs as $key => $value)
                <?php $value1 = substr($value, -44); /*dd($value1);*/ $value2 = strpos($value1, '.txt') || strpos($value1, '.pdf'); /*dd($value2);*/ ?>
                    @if($value2 != false)
                        <a href="{{ route('getCarDoc',[$value1]) }}" class="btn btn-sm btn-outline-info" target="blank">Link{!!++$i!!}</a>
                        @else
                        @endif
                @endforeach
            </td>
        </tr>
        <tr><th>{{__('general.Car_Note_Short') }}</th>
        <td>{!! $cargarage->carnote !!}</td></tr>

    </table>

    <a href="{{ route('cargarage.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop