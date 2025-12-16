@extends('layouts.app')

@section('content')
@php
use App\Models\CarPic;
@endphp

<title>{{ __('general.Car_Garage') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Garage')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('cargarage.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <!-- if $cargaragedefault return no data (null) then a car should be made as default -->
        @if(!$cargaragedefault && $userCarsCount > 0)
            <div class="col-md-12 bg-danger text-white text-center mb-2">
                {{ __('general.Make_Car_Default_Info') }}
            </div>
        @endif

        <div class="row justify-content-sm-center">
            @if (count($cargarages) > 0)
                @foreach ($cargarages as $cargarage)
                    <?php
                    $carpath = CarPic::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpath');
                    $carpicture = CarPic::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpicture');
                    ?>
                    <div class="col-md-3">
                        <div class="card shadow mb-4 shadow-lg">
                            <div class="card-header bg-secondary">             
                                <img src="{{ route('getCar', $carpath . '/' . $carpicture) }}" class="card-img-top" alt="MyCar"  style="height: 10rem;"></img>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{!! $cargarage->carname !!}<!--  {!! $cargarage->carmodel !!} --></h5>
                                <a href="{{ route('cargarage.show',[$cargarage->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.Car_View') }}</a>
                                <a href="{{ route('cargarage.edit',[$cargarage->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Car_Edit') }}</a>
                                <a href="{{ route('cargarage.copy', $cargarage->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('general.Copy_Confirm')}}');"></i></a>
                                <form method="POST" action="{{ route('cargarage.destroy',[$cargarage->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Car_Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Car_Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                </form>
                                @if($cargarage->make_default == 'NO')
                                <span><a href="{{ route('cargarage.makeDefault',[$cargarage->id]) }}" class="btn btn-sm btn-outline-secondary float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Make_Car_Default_Text')}}">{{__('general.Make_Car_Default') }}</a></span>
                                @else
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <tr>
                    <td colspan="4">{{ __('general.No_Entries_in_Table') }}</td>
                </tr>
            @endif
        </div>
    </div>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('cargarage.mass_destroy') }}';
    </script>

@endsection