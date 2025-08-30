<div class="col-md-4 p-2">
    <div class="card shadow text-bg-light mb-3">
        <div class="card-header bg-secondary text-light">
            {{ __('general.Currency') }}
        </div>
        <div class="card-body">
            
            <form enctype="multipart/form-data" method="POST" action="{{ route('carcurrencytype.store') }}" style="display: inline;">
            @csrf
                <div class="row">
                    <div class="col-md-6 mb-1">
                        <input type="text" name="symbol" value="{{ old('symbol') }}" id="currencySymbol" class="form-control" aria-label="currencySymbol" placeholder="{{ __('$...') }}" required>
                    </div>
                    <div class="col-md-6 mb-1">
                        <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="name" class="form-control" aria-label="name" placeholder="{{ __('USD...') }}" required>
                    </div>
                </div>
                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            </form>
            <hr>

            <table id="carcurrencytype" class="table table-bordered table-hover table-condensed table-responsive text-start {{ count($carcurrencytypes) > 0 ? 'datatable' : '' }} dt-select">
                <thead>
                    <tr>
                        <th>{{ __('general.Symbol') }}</th>
                        <th>{{ __('general.Name') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($carcurrencytypes) > 0)
                        @foreach ($carcurrencytypes as $carcurrencytype)
                            <tr data-entry-id="{{ $carcurrencytype->id }}">
                                <td>{!! $carcurrencytype->symbol !!}</td>
                                <td>{!! $carcurrencytype->name !!}</td>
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
                                                <div class="row">
                                                    <div class="col-md-6 mb-1">
                                                        <input type="text" name="symbol" value="{{ old('symbol', $carcurrencytype->symbol ?? '') }}" id="currencySymbol" class="form-control" aria-label="currencySymbol" placeholder="{{ __('$...') }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-1">
                                                        <input type="text" name="name" maxlength="45" value="{{ old('name', $carcurrencytype->name ?? '') }}" id="name" class="form-control" aria-label="name" placeholder="{{ __('USD...') }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                                                <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
                                                <a href="{{ route('carcurrencytype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </form>

                                <form method="POST" action="{{ route('carcurrencytype.destroy',[$carcurrencytype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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