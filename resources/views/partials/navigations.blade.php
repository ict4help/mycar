<!-- <nav class="shadow-lg navbar border-bottom border-body rounded" data-bs-theme="dark" style="height: 2.3rem;"> -->
<nav class="navbar" style="height: 2.8rem;">
  <div class="container-fluid text-dark">
    <!-- <a class="navbar-brand position-absolute top-0 start-0 p-1 top-0" href="{{ route('dashboard.index') }}">{{ __('general.App_Name') }}</a> -->

    <div class="switch position-absolute top-1 start-50">
        @include('components.language-switch')
    </div>

    <button class="navbar-toggler position-absolute p-1 end-0 fs-6 bg-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" aria-expanded="false" aria-label="Toggle navigation" style="height: 1.8rem;">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end" style="width: 14rem;" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">{{ __('general.Menu') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <!-- PayPal Donation Button Status -->
        <?php  
            use App\Models\Setting;
            $paypaldonationstatus = Setting::orderBy('id', 'desc')->value('paypaldonation');
        ?>
        @if ($paypaldonationstatus === 'Enabled')        
           @include('partials.paypaldonation')           
        @else
        @endif        
        <div class="dropdown mt-3">
          <button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
            {{ __('general.Car_Garage') }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('cargarage.index') }}">{{ __('general.View') }}</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="{{ route('cargarage.create') }}">{{ __('general.Create') }}</a><li>
          </ul>
        </div>
        <div class="dropdown mt-3">
          <button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
            {{ __('general.Car_Service') }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('carservice.index') }}">{{ __('general.View') }}</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="{{ route('carservice.create') }}">{{ __('general.Create') }}</a><li>
          </ul>
        </div>
        <div class="dropdown mt-3">
          <button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
            {{ __('general.Car_Expenses') }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('carexpense.index') }}">{{ __('general.View') }}</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="{{ route('carexpense.create') }}">{{ __('general.Create') }}</a><li>
          </ul>
        </div>
        <div class="dropdown mt-3">
          <button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
            {{ __('general.Car_Shops') }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('carshop.index') }}">{{ __('general.View') }}</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="{{ route('carshop.create') }}">{{ __('general.Create') }}</a><li>
          </ul>
        </div>
        <div class="dropdown mt-3">
          <button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
            {{ __('general.Car_Locations') }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('carlocation.index') }}">{{ __('general.View') }}</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="{{ route('carlocation.create') }}">{{ __('general.Create') }}</a><li>
          </ul>
        </div>

        <div class="dropdown mt-3">
          <a href="{{ route('type.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
            {{ __('general.Types') }}
          </a>
        </div><br>

        <!-- Description Status -->
        <?php  
            $descstatus1 = Setting::orderBy('id', 'desc')->value('descstatus');
        ?>
        @if ($descstatus1 === 'Enabled')
            <a href="{{ url('/description') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
              {{ __('general.Description') }}
            </a>       
        @else
        @endif
        <!-- Description Status -->
        <?php  
            $docstatus1 = Setting::orderBy('id', 'desc')->value('docstatus');
        ?>
        @if ($docstatus1 === 'Enabled')
            <a href="{{ url('/documentation') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
              {{ __('general.Documentation') }}
            </a>       
        @else
        @endif

        @auth
        @if(Auth::user()->role == 'Admin')
        <div class="dropdown mt-3">
            <a href="{{ route('setting.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
            <span class="badge bg-dark" style="height: 1rem;" style="width: 1rem;"><img src="{{route('getIcon', ['settings-20.png'])}}"></img></span><div class="p-1">{{ __('general.Settings') }}</div></a>
        </div>
        @else
        @endif

        <div class="dropdown mt-3">
          <button class="btn  btn-outline-dark dropdown-toggle text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ Auth::user()->name }}
          </button>
          <ul class="dropdown-menu" style="width: 12rem;">
            <li><a class="dropdown-item text-center" href="{{ route('profile.edit') }}">{{ __('general.Profile') }}</a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
              <a class="dropdown-item text-center" href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('general.Sign_Out') }}</a>
              </form>
            </li>
          </ul>
        </div>
        @endauth
      </div>
    </div>
  </div>
</nav>