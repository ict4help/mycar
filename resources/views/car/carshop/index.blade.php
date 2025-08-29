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
    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($carshops) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%;">
        <thead>
            <tr>
                <th>{{ __('general.Car_Shop_Name') }}</th>
                <th>{{ __('general.Car_Location_Name') }}</th>
                <th>{{__('general.Options') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($carshops) > 0)
                @foreach ($carshops as $carshop)
                    <tr data-entry-id="{{ $carshop->id }}">
                        <td>{{ $carshop->name }}</td>
                        <td>{!! \Illuminate\Support\Str::limit($carshop->shopLocation['name'], 25) !!}</td>
                        <td>                        
                            <a href="{{ route('carshop.show',[$carshop->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                            <a href="{{ route('carshop.edit',[$carshop->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>

                            <form method="POST" action="{{ route('carshop.destroy',[$carshop->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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

@stop

@section('javascript')
    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('carshop.mass_destroy') }}';
    </script>
@endsection