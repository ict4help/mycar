<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
            	{{ __('general.Services') }}
            </div>
            <span class="float-end">{{$servicescount}}</span>
        </div>
        <div class="card-body text-center">
            <a href="{{route('carservice.index')}}" class="bi bi-ev-front-fill fs-3"></a>
        </div>
    </div>
</div>

<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
            	{{ __('general.Expenses') }}
            </div>
            <span class="float-end">{{$expensescount}}</span>
        </div>
        <div class="card-body text-center">
            <a href="{{route('carexpense.index')}}" class="bi bi-basket-fill fs-3"></a>
        </div>
    </div>
</div>

<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
            	{{ __('general.Shops') }}
            </div>
            <span class="float-end">{{$shopscount}}</span>
        </div>
        <div class="card-body text-center">
            <a href="{{route('carshop.index')}}" class="bi bi-shop fs-3"></a>
        </div>
    </div>
</div>

<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
            	{{ __('general.Locations') }}
            </div>
            <span class="float-end">{{$locationscount}}</span>
        </div>
        <div class="card-body text-center">
            <a href="{{route('carlocation.index')}}" class="bi bi-geo-alt-fill fs-3"></a>
        </div>
    </div>
</div>

<div class="col-md-4 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
            	{{ __('general.Total_Services_This_Month') }}
            </div>
            <span class="float-end">{{$totalpaidservices}}</span>
        </div>
        <div class="card-body text-center">
            <div class="bi bi-wallet-fill fs-3"></div>
        </div>
    </div>
</div>

<div class="col-md-4 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
                {{ __('general.Total_Paid_This_Month') }}
            </div>
            <span class="float-end">{{$totalpaid}}</span>
        </div>
        <div class="card-body text-center">
            <div class="bi bi-wallet-fill fs-3"></div>
        </div>
    </div>
</div>

<div class="col-md-4 mb-4">
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="float-start">
                {{ __('general.Total_Expenses_This_Month') }}
            </div>
            <span class="float-end">{{$totalpaidexpenses}}</span>
        </div>
        <div class="card-body text-center">
            <div class="bi bi-wallet-fill fs-3"></div>
        </div>
    </div>
</div>