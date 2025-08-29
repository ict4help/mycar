@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Service') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-ev-front-fill"></i> {{ __('general.Car_Service')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('carservice.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
            <table id="exampleCarService" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($carservices) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%">
                <thead>
                    <tr>
                        <!-- <th style="text-align:center;"><input type="checkbox" id="select-all" /></th> -->
                        <th>{{ __('general.Car_Name') }}</th>
                        <th>{{ __('general.Car_Service_Shop_Name') }}</th>
                        <th>{{ __('general.Car_Service_Type') }}</th>
                        <th>{{ __('general.Car_Service_Date') }}</th>
                        <th>{{ __('general.Car_Odometer') }}</th>
                        <th>{{ __('general.Car_Odometer_Type_Short') }}</th>
                        <th>{{ __('general.Car_Service_Cost') }}</th>
                        <th>{{ __('general.Currency') }}</th>
                        <th>{{ __('general.Car_Service_Note') }}</th>
                        <th>{{__('general.Car_Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carservices) > 0)
                        @foreach ($carservices as $carservice)
                            <tr data-entry-id="{{ $carservice->id }}">
                                <td>{!! $carservice->carGarage['name'] ?? ''!!}</td>
                                <td>{!! $carservice->carShop['name'] ?? ''!!}</td>
                                <td>{!! $carservice->carServiceType['name'] ?? ''!!}</td>
                                <td>{!! $carservice->servicedate !!}</td>
                                <td>{!! $carservice->carodometer !!}</td>
                                <td>{!! $carservice->carOdometerType['name'] ?? ''!!}</td>
                                <td>{!! $carservice->servicecost !!}</td>
                                <td>{!! $carservice->carCurrency['name'] ?? ''!!}</td>
                                <td>{!! \Illuminate\Support\Str::limit($carservice->servicenote, 20) !!}</td>
                                <td>
                                    <a href="{{ route('carservice.show',[$carservice->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('carservice.edit',[$carservice->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>

                                    <form method="POST" action="{{ route('carservice.destroy',[$carservice->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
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

    <script type="text/javascript">
        $('#exampleCarService').DataTable({
            layout: {
              topStart: {
                  buttons: ['copy', 'csv', 'excel', 'print']
              }
            },
            scrollX: true,
            responsive: true,
            //columnDefs: [{ width: '8%', targets: 0 }] //the width of an column (e.g. 1 is first one)

        });
    </script>

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('carservice.mass_destroy') }}';
    </script>

@endsection