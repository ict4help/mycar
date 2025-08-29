@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Locations') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-geo-alt-fill"></i> {{ __('general.Car_Locations')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('carlocation.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
            <table id="exampleLocations" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($carlocations) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%">
                <thead>
                    <tr>
                        <th>{{ __('general.Car_Location_Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carlocations) > 0)
                        @foreach ($carlocations as $carlocation)
                            <tr data-entry-id="{{ $carlocation->id }}">
                                <td>{!! $carlocation->name !!}</td>
                                <td>                        
                                <a href="{{ route('carlocation.show',[$carlocation->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                <a href="{{ route('carlocation.edit',[$carlocation->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>

                                <form method="POST" action="{{ route('carlocation.destroy',[$carlocation->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                </form>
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
        $('#exampleLocations').DataTable({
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
        window.route_mass_crud_entries_destroy = '{{ route('carlocation.mass_destroy') }}';
    </script>

@endsection