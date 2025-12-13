<div class="col-md-4 p-2">
    <div class="card shadow text-bg-light mb-3">
        <div class="card-header bg-secondary text-light">
            {{ __('general.Car_Odometer_Type') }}
        </div>
        <div class="card-body">

            <form enctype="multipart/form-data" method="POST" action="{{ route('carodometertype.store') }}" style="display: inline;">
            @csrf
            <div class="mb-1 form-group">
                <div class="mb-1 form-group">
                    <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="carodometertypesName" class="form-control" aria-label="carodometertypesName" placeholder="{{ __('general.Car_Odometer_Type_Placeholder') }}" required>
                </div>
                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            </div>
            </form>
            <hr>
            
            <table id="carodometertype" class="table table-bordered table-hover table-condensed table-responsive text-start {{ count($carodometertypes) > 0 ? 'datatable' : '' }} dt-select">
                <thead>
                    <tr>
                        <th>{{ __('general.Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carodometertypes) > 0)
                        @foreach ($carodometertypes as $carodometertype)
                            <tr data-entry-id="{{ $carodometertype->id }}">
                                <td>{!! $carodometertype->name !!}</td>
                                <td>                        
                                <!-- <a href="{{ route('carodometertype.show',[$carodometertype->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.View') }}</a> -->
                                <!-- <a href="{{ route('carodometertype.edit',[$carodometertype->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Edit') }}</a> -->

                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#carodometertypeModal{{$carodometertype->id}}">
                                  {{__('general.Edit') }}
                                </button>

                                <form enctype="multipart/form-data" method="POST" action="{{ route('carodometertype.update', $carodometertype->id) }}" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal fade" id="carodometertypeModal{{$carodometertype->id}}" tabindex="-1" aria-labelledby="carodometertypeModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="carodometertypeModalLabel">{{ __('general.Car_Odometer_Type') }}</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-1 form-group">
                                                        <label class="input-group mb-1" for="carodometertypesName">{{ __('general.Car_Odometer_Type') }}</label>
                                                        <input type="text" name="name" maxlength="45" value="{{ old('name', $carodometertype->name ?? '') }}" id="carodometertypesName" class="form-control" aria-label="carodometertypesName" placeholder="{{ __('general.Car_Odometer_Type_Placeholder') }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                                                    <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
                                                    <a href="{{ route('carodometertype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('carodometertype.destroy',[$carodometertype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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