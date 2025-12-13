<div class="col-md-4 p-2">
    <div class="card shadow text-bg-light mb-3">
        <div class="card-header bg-secondary text-light">
            {{ __('general.Car_Fuel_Type') }}
        </div>
        <div class="card-body">
            
            <form enctype="multipart/form-data" method="POST" action="{{ route('carfueltype.store') }}" style="display: inline;">
            @csrf
                <div class="mb-1 form-group">
                    <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="name" class="form-control" aria-label="name" placeholder="{{ __('general.Car_Fuel_Type_Placeholder') }}" required>
                </div>
                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            </form>
            <hr>

            <table id="carfueltype" class="table table-bordered table-hover table-condensed table-responsive text-start {{ count($carfueltypes) > 0 ? 'datatable' : '' }} dt-select">
                <thead>
                    <tr>
                        <th>{{ __('general.Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carfueltypes) > 0)
                        @foreach ($carfueltypes as $carfueltype)
                            <tr data-entry-id="{{ $carfueltype->id }}">
                                <td>{!! $carfueltype->name !!}</td>
                                <td>
                                <!-- <a href="{{ route('carfueltype.show',[$carfueltype->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.View') }}</a> -->
                                <!-- <a href="{{ route('carfueltype.edit',[$carfueltype->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Edit') }}</a> -->

                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#carfueltypeModal{{$carfueltype->id}}">
                                  {{__('general.Edit') }}
                                </button>                    

                                <form enctype="multipart/form-data" method="POST" action="{{ route('carfueltype.update', $carfueltype->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <div class="modal fade" id="carfueltypeModal{{$carfueltype->id}}" tabindex="-1" aria-labelledby="carfueltypeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="carfueltypeModalLabel">{{ __('general.Car_Fuel_Type') }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-1 form-group">
                                                    <label class="input-group mb-1" for="name">{{ __('general.Car_Fuel_Type') }}</label>
                                                    <input type="text" name="name" maxlength="45" value="{{ old('name', $carfueltype->name ?? '') }}" id="name" class="form-control" aria-label="name" placeholder="{{ __('general.Car_Fuel_Type_Placeholder') }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                                                    <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
                                                <a href="{{ route('carfueltype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </form>                          

                                <form method="POST" action="{{ route('carfueltype.destroy',[$carfueltype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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