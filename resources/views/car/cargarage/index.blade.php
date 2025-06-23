@extends('layouts.app')

@section('content')
<?php use App\Models\CarDoc; ?>

<title>{{ __('general.Car_Garage') }}</title>

<div class="text-center text-secondary fs-4">{{ __('general.Car_Garage') }}</div><br>

<div class="container-fluid">
    <div class="row justify-content-sm-center">
    <!-- <div class="row ms-4"> -->
        @if (count($cargarages) > 0)
            @foreach ($cargarages as $cargarage)
                <?php
                $carpath = CarDoc::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpath');
                $carpicture = CarDoc::where('carid', $cargarage->id)->where('car_selection', 1)->value('carpicture');
                $path = 'myfiles/uploads/Car' .'/' .$carpath .'/' .$carpicture;
                //dd($path);
                ?>
                <div class="card shadow mx-2 mb-2" style="width: 26rem;">              
                    <img src="{{$path}}" class="card-img-top shadow" style="height: 13rem;" style="width: 18rem;" alt=""></img>
                    <div class="card-body">
                        <h5 class="card-title">{!! $cargarage->carname !!}<!--  {!! $cargarage->carmodel !!} --></h5>
                        <a href="{{ route('cargarage.show',[$cargarage->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.Car_View') }}</a>
                        <a href="{{ route('cargarage.edit',[$cargarage->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Car_Edit') }}</a>
                        <a href="{{ route('cargarage.copy', $cargarage->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('general.Copy_Confirm')}}');"></i></a>
                        {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans(__('general.Car_Delete_Confirm'))."');", 'route' => ['cargarage.destroy', $cargarage->id])) !!}
                        {!! Form::submit(__('general.Car_Delete'), array('class' => 'btn btn-sm btn-outline-danger')) !!}
                        {!! Form::close() !!}
                        @if($cargarage->make_default === null OR $cargarage->make_default === '' OR $cargarage->make_default === 'NO')
                        <span><a href="{{ route('cargarage.makeDefault',[$cargarage->id]) }}" class="btn btn-sm btn-outline-secondary float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Make_Car_Default_Text')}}">{{__('general.Make_Car_Default') }}</a></span>
                        @else
                        @endif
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

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('cargarage.mass_destroy') }}';
    </script>

@endsection