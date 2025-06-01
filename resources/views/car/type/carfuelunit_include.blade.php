<div class="p-2" style="width: 26rem;">
    <div class="card shadow text-bg-light mb-3">
        <div class="card-header bg-success text-light">
            {{ __('general.Car_Fuel_Unit') }}
        </div>
        <div class="card-body">
            
            {!! Form::open(['method' => 'POST', 'route' => ['carfuelunit.store'], 'files' => true,]) !!}
            <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carfuelunit.store') }}" style="display: inline;">
            @csrf -->
            <div class="mb-1 form-group">
                {!! Form::text('fuelunitname', null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.New_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('fuelunitname'))
                    <p class="help-block">
                        {{ $errors->first('fuelunitname') }}
                    </p>
                @endif
            </div>
            {!! Form::submit('Save', ['class' => 'btn btn-sm btn-success']) !!}
            {!! Form::close() !!}
            <!-- </form> -->
            <hr>

            <table id="carfuelunit" class="table table-bordered table-hover table-condensed table-responsive text-start {{ count($carfuelunits) > 0 ? 'datatable' : '' }} dt-select">
                <thead>
                    <tr>
                        <th>{{ __('general.Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carfuelunits) > 0)
                        @foreach ($carfuelunits as $carfuelunit)
                            <tr data-entry-id="{{ $carfuelunit->id }}">
                                <td>{!! $carfuelunit->fuelunitname !!}</td>
                                <td>
                                <!-- <a href="{{ route('carfuelunit.show',[$carfuelunit->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.View') }}</a> -->
                                <!-- <a href="{{ route('carfuelunit.edit',[$carfuelunit->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Edit') }}</a> -->

                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#carfuelunitModal{{$carfuelunit->id}}">
                                  {{__('general.Edit') }}
                                </button>                    

                                <form enctype="multipart/form-data" method="POST" action="{{ route('carfuelunit.update', $carfuelunit->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <div class="modal fade" id="carfuelunitModal{{$carfuelunit->id}}" tabindex="-1" aria-labelledby="carfuelunitModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="carfuelunitModalLabel">{{ __('general.Car_Fuel_Unit') }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-1 form-group">
                                                    {!! Form::label('fuelunitname', __('general.Car_Fuel_Unit'), ['class' => 'control-label']) !!}
                                                    {!! Form::text('fuelunitname', old('fuelunitname', $carfuelunit->fuelunitname), ['class' => 'form-control', 'required' => 'true']) !!}
                                                    <p class="help-block"></p>
                                                    @if($errors->has('fuelunitname'))
                                                        <p class="help-block">
                                                            {{ $errors->first('fuelunitname') }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                {!! Form::submit( __('general.Update'), ['class' => 'btn btn-success']) !!}
                                                    <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
                                                    <a href="{{ route('type.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </form>                          

                                {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans(__('general.Delete_Confirm'))."');", 'route' => ['carfuelunit.destroy', $carfuelunit->id])) !!}
                                {!! Form::submit(__('general.Delete'), array('class' => 'btn btn-sm btn-outline-danger')) !!}
                                {!! Form::close() !!}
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