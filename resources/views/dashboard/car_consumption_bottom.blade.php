<div class="col-md-4 mb-4">
    <div class="card shadow bg-warning p-4">
        <div class="d-inline">
            <div class="float-start">{{ __('general.Last_Fuel_Consume_Price') }}</div>
            <div class="float-end">{{ number_format($fuelConsumption['fuel_cost'], 2) }} {{ $currencySymbol }}</div>
        </div>
    </div>
</div>

<div class="col-md-4 mb-4">
    <div class="card shadow bg-success p-4">
        <div class="d-inline">
            <div class="float-start">{{ __('general.Last_Fuel_Consume_QTY') }}</div>
            <div class="float-end">{{ number_format($fuelConsumption['fuel_qty'], 2) }} {{ $fuelConsumption['fuel_unit'] }}</div>
        </div>
    </div>
</div>

<div class="col-md-4 mb-4">
    <div class="card shadow bg-info p-4">
        <div class="d-inline">
            <div class="float-start">{{ __('general.Last_Fuel_Consume_Percent') }}</div>
            <div class="float-end">{{ number_format($fuelConsumption['consumption'], 2) }} {{ $fuelConsumption['fuel_unit'] }}</div>
        </div>
    </div>
</div>