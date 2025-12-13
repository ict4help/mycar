@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Expenses') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-basket-fill"></i> {{ __('general.Car_Expenses')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('carexpense.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($carexpenses) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%">
                <thead>
                    <tr>
                        <th>{{ __('general.ID') }}</th>
                        <th>{{ __('general.Car_Name') }}</th>
                        <th>{{ __('general.Car_Shop_Name') }}</th>
                        <th>{{ __('general.Car_Expense_Type_Short') }}</th>
                        <th>{{ __('general.Car_Expense_QTY') }}</th>
                        <th>{{ __('general.Car_Expense_Date') }}</th>
                        <th>{{ __('general.Car_Odometer') }}</th>
                        <th>{{ __('general.Car_Odometer_Type_Short') }}</th>
                        <th>{{ __('general.Car_Expense_TankFull_Short') }}</th>               
                        <th>{{ __('general.Car_Expense_Cost') }}</th>
                        <th>{{ __('general.Currency') }}</th>
                        <th>{{ __('general.Car_Expense_Note') }}</th>
                        <th>{{__('general.Car_Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carexpenses) > 0)
                        @foreach ($carexpenses as $carexpense)
                            <tr data-entry-id="{{ $carexpense->id }}">
                                <td>{!! $carexpense->id !!}</td>
                                <td>{!! $carexpense->carGarage['name'] ?? ''!!}</td>
                                <td>{!! $carexpense->carShop['name'] ?? ''!!}</td>
                                <td>{!! $carexpense->carExpenseType['name'] ?? ''!!}</td>
                                <td>{!! $carexpense->expensesqty !!}</td>
                                <td>{!! $carexpense->shopdate !!}</td>
                                <td>{!! $carexpense->carodometer !!}</td>
                                <td>{!! $carexpense->carOdometerType['name'] ?? ''!!}</td> 
                                <td>{!! $carexpense->tankfull !!}</td>                       
                                <td>{!! $carexpense->expensescost !!}</td>
                                <td>{!! $carexpense->carCurrency['name'] ?? ''!!}</td>
                                <!-- <td>{!! $carexpense->expensesnote !!}</td> -->
                                <td>{!! \Illuminate\Support\Str::limit($carexpense->expensesnote, 20) !!}</td>
                                <td>
                                    <div class="input-group">
                                        <a href="{{ route('carexpense.show',[$carexpense->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                        <a href="{{ route('carexpense.edit',[$carexpense->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>
                                        <form method="POST" action="{{ route('carexpense.destroy',[$carexpense->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop

@section('javascript')
    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('carexpense.mass_destroy') }}';
    </script>
@endsection