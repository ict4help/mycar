@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Service') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-shop"></i> {{ __('general.Car_Shops')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('carshop.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
    <table id="exampleCarShop" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($carshops) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%;">
        <thead>
            <tr>
                <th>{{ __('general.Car_Shop_Name') }}</th>
                <th>{{__('general.Options') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($carshops) > 0)
                @foreach ($carshops as $carshop)
                    <tr data-entry-id="{{ $carshop->id }}">
                        <!-- <td>{!! $carshop->shop_name !!}</td> -->
                        <td>{!! \Illuminate\Support\Str::limit($carshop->shop_name, 25) !!}</td>
                        <td>                        
                        <a href="{{ route('carshop.show',[$carshop->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.Car_Shop_View') }}</a>
                        <a href="{{ route('carshop.edit',[$carshop->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Car_Shop_Edit') }}</a>

                        {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans(__('general.Delete_Confirm'))."');", 'route' => ['carshop.destroy', $carshop->id])) !!}
                        {!! Form::submit(__('general.Car_Delete'), array('class' => 'btn btn-sm btn-outline-danger')) !!}
                        {!! Form::close() !!}
                        </td>
                    </tr>
                @endforeach
            @else
            @endif
        </tbody>
    </table>
</div>

@stop

@section('javascript')

    <script type="text/javascript">
        $('#exampleCarShop').DataTable({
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
        window.route_mass_crud_entries_destroy = '{{ route('carshop.mass_destroy') }}';
    </script>

@endsection