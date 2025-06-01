@extends('layouts.app')

<title>{{ __('general.Car_Expenses') }}</title>

@section('content')

<div class="container-fluid">

    <div class="row">
    @if (count($carexpenses) > 0)
        @foreach ($carexpenses as $carexpense)
            <div class="card" style="width: 20rem;">
                <!-- <div class="card-header bg-white">
                    <img src="{{$caraccessories}}" style="width: 5em;" style="hight: 5em;" alt=""></img>
                    <img src="{{$expensesicon}}" style="width: 5em;" style="hight: 5em;" alt=""></img>
                    <img src="{{$carinsurance}}" style="width: 5em;" style="hight: 5em;" alt=""></img>
                </div> -->
                <div class="card-header bg-white">
                    <h5 class="card-title float-start">{!! $carexpense->carid !!}<!--  {!! $carexpense->carmodel !!} --></h5>
                    <div class="btn btn-sm btn-outline-danger float-end">{{ $carexpense->carodometer }} {{ $carexpense->carodometertype }}</div>
                </div>

                <div class="card-body">                        
                    <div class="btn btn-sm btn-outline-success">{!! \Illuminate\Support\Str::limit($carexpense->shopname, 20) !!}</div>
                    <div class="btn btn-sm btn-outline-info">{{ $carexpense->shoplocation }}</div>
                </div>
                <div class="card-body">                        
                    <div class="text">{!! \Illuminate\Support\Str::limit($carexpense->expensesnote, 35) !!}</div>
                </div><hr>
                <div class="card-header bg-white">
                    <div class="btn btn-sm btn-outline-info float-start">{{ $carexpense->expensescost }} {{ $carexpense->currency }}</div>
                    <div class="btn btn-sm btn-outline-danger float-end">{{ $carexpense->shopdate }}</div>
                </div>
                <div class="card-header bg-dark">
                    <!-- Button trigger modal -->
                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#carexpenseModal">{{__('general.Car_View') }}
                    </button>
                    <!-- <a href="{{ route('carexpense.show',[$carexpense->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.Car_View') }}</a> -->
                    <a href="{{ route('carexpense.edit',[$carexpense->id]) }}" class="btn btn-sm btn-outline-success text-white">{{__('general.Car_Edit') }}</a>
                    {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans("Are you sure?")."');", 'route' => ['carexpense.destroy', $carexpense->id])) !!}
                    {!! Form::submit(__('general.Car_Delete'), array('class' => 'btn btn-sm btn-outline-danger float-end')) !!}
                    {!! Form::close() !!}
                </div>
            </div>&nbsp;
            @include('car/carexpense.show_modal')
        @endforeach
    @else
    @endif
    </div><hr>
</div>

<div class="container-fluid">
    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive {{ count($carexpenses) > 0 ? 'datatable' : '' }} dt-select">
        <thead>
            <tr>
                <!-- <th style="text-align:center;"><input type="checkbox" id="select-all" /></th> -->
                <th>{{ __('general.Car_Name') }}</th>
                <th>{{ __('general.Car_Expense_Type_Short') }}</th>
                <th>{{__('general.Car_Options') }}</th>

                <!-- <th><a href="{{ route('carexpense.create') }}" class="btn btn-link btn-success">Add Car</a>&nbsp;</th> -->
            </tr>
        </thead>
        
        <tbody>
            @if (count($carexpenses) > 0)
                @foreach ($carexpenses as $carexpense)
                    <tr data-entry-id="{{ $carexpense->id }}">
                        <!-- <td></td> -->
                        <td>{!! $carexpense->carid !!}</td>
                        <td>{!! $carexpense->expensestype !!}</td>
                        <td>                        
                        <a href="{{ route('carexpense.show',[$carexpense->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.Car_View') }}</a>
                        <a href="{{ route('carexpense.edit',[$carexpense->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Car_Edit') }}</a>

                        {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans("Are you sure?")."');", 'route' => ['carexpense.destroy', $carexpense->id])) !!}
                        {!! Form::submit(__('general.Car_Delete'), array('class' => 'btn btn-sm btn-outline-danger')) !!}
                        {!! Form::close() !!}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No entries in table</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('carexpense.mass_destroy') }}';
    </script>

@endsection