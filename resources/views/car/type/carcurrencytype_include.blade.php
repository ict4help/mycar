<div class="p-2" style="width: 26rem;">
    <div class="card shadow text-bg-light mb-3">
        <div class="card-header bg-success text-light">
            {{ __('general.Currency') }}
        </div>
        <div class="card-body">
            
            {!! Form::open(['method' => 'POST', 'route' => ['carcurrencytype.store'], 'files' => true,]) !!}
            <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('carcurrencytype.store') }}" style="display: inline;">
            @csrf -->
            <div class="mb-1 form-group">
                {!! Form::text('currencyname', null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.New_Placeholder')]) !!}
                <p class="help-block"></p>
                @if($errors->has('currencyname'))
                    <p class="help-block">
                        {{ $errors->first('currencyname') }}
                    </p>
                @endif
            </div>
            {!! Form::submit('Save', ['class' => 'btn btn-sm btn-success']) !!}
            {!! Form::close() !!}
            <!-- </form> -->
            <hr>

            <table id="carcurrencytype" class="table table-bordered table-hover table-condensed table-responsive text-start {{ count($carcurrencytypes) > 0 ? 'datatable' : '' }} dt-select">
                <thead>
                    <tr>
                        <th>{{ __('general.Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carcurrencytypes) > 0)
                        @foreach ($carcurrencytypes as $carcurrencytype)
                            <tr data-entry-id="{{ $carcurrencytype->id }}">
                                <td>{!! $carcurrencytype->currencyname !!}</td>
                                <td>
                                <!-- <a href="{{ route('carcurrencytype.show',[$carcurrencytype->id]) }}" class="btn btn-sm btn-outline-info">{{__('general.View') }}</a> -->
                                <!-- <a href="{{ route('carcurrencytype.edit',[$carcurrencytype->id]) }}" class="btn btn-sm btn-outline-success">{{__('general.Edit') }}</a> -->

                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#carcurrencytypeModal{{$carcurrencytype->id}}">
                                  {{__('general.Edit') }}
                                </button>                    

                                <form enctype="multipart/form-data" method="POST" action="{{ route('carcurrencytype.update', $carcurrencytype->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <div class="modal fade" id="carcurrencytypeModal{{$carcurrencytype->id}}" tabindex="-1" aria-labelledby="carcurrencytypeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="carcurrencytypeModalLabel">{{ __('general.Currency') }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-1 form-group">
                                                    {!! Form::label('currencyname', __('general.Currency'), ['class' => 'control-label']) !!}
                                                    {!! Form::text('currencyname', old('currencyname', $carcurrencytype->currencyname), ['class' => 'form-control', 'required' => 'true']) !!}
                                                    <p class="help-block"></p>
                                                    @if($errors->has('currencyname'))
                                                        <p class="help-block">
                                                            {{ $errors->first('currencyname') }}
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

                                {!! Form::open(array('style' => 'display: inline;', 'method' => 'DELETE', 'onsubmit' => "return confirm('".trans(__('general.Delete_Confirm'))."');", 'route' => ['carcurrencytype.destroy', $carcurrencytype->id])) !!}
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