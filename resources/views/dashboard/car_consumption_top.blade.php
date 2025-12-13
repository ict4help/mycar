<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fa fa-gas-pump me-2"></i> Fuel Consumption ({{ $fuelConsumption['fuel_type_name'] }})
        </h5>
    </div>
    <div class="card-body">

        <div class="row text-center">

            <div class="col-md-3 mb-3">
                <h6 class="text-muted">{{ __('general.Previous_Full_Tank') }}</h6>
                <div class="fw-bold">{{ number_format($fuelConsumption['from_odometer']) }} km</div>
            </div>

            <div class="col-md-3 mb-3">
                <h6 class="text-muted">{{ __('general.Last_Full_Tank') }}</h6>
                <div class="fw-bold">{{ number_format($fuelConsumption['to_odometer']) }} km</div>
            </div>

            <div class="col-md-3 mb-3">
                <h6 class="text-muted">{{ __('general.Distance') }}</h6>
                <div class="fw-bold">{{ number_format($fuelConsumption['distance'], 1) }} km</div>
            </div>

            <div class="col-md-3 mb-3">
                <h6 class="text-muted">{{ __('general.QTY_Fuel_Used') }}</h6>
                <div class="fw-bold">
                    {{ number_format($fuelConsumption['fuel_qty'], 2) }} {{ $fuelConsumption['fuel_unit'] }}
                </div>
            </div>

        </div>

        <hr>

        <div class="row text-center">

            <div class="col-md-4 mb-3">
                <h6 class="text-muted">{{ __('general.Last_Fuel_Consume_Price') }}</h6>
                <div class="fw-bold">{{ number_format($fuelConsumption['fuel_cost'], 2) }} {{ $currencySymbol }}</div>
            </div>

            <div class="col-md-4 mb-3">
                <h6 class="text-muted">{{ __('general.Last_Fuel_Consume_Percent') }}</h6>
                <div class="fw-bold">
                    {{ number_format($fuelConsumption['consumption'], 2) }} {{ $fuelConsumption['fuel_unit'] }}
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <h6 class="text-muted">{{ __('general.Last_Fuel_Consume_Price') }} /100</h6>
                <div class="fw-bold">
                    {{ number_format($fuelConsumption['cost_per_100km'], 2) }} {{ $currencySymbol }}
                </div>
            </div>

        </div>

    </div>
</div>