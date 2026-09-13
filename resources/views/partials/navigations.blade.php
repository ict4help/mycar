<!-- <nav class="shadow-lg navbar border-bottom border-body rounded" data-bs-theme="dark" style="height: 2.3rem;"> -->
<nav class="navbar" style="height: 2.8rem;">
	<div class="container-fluid text-dark">

		<div class="d-flex align-items-center w-100 position-relative">

			<div class="position-absolute start-50 translate-middle-x">
				@include('components.language-switch')
			</div>

			{{-- Alerts + Toggler on right --}}
	    	<div class="ms-auto d-flex align-items-center gap-5">
	    		{{-- Alerts icon --}}
				<a href="{{route('cronjob.index')}}" type="button position-relative" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{ __('general.Alerts') }}">
					@if($statusAlert > 0)
						<i class="bi bi-exclamation-circle-fill top-0 mt-1 position-absolute text-danger bg-white rounded fs-4 pulse-alert"></i>
					@endif
				</a>					
				{{-- Offcanvas toggler --}}
				<button class="navbar-toggler p-1 end-0 fs-6 bg-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" aria-expanded="false" aria-label="Toggle navigation" style="height: 1.8rem;">
					<span class="navbar-toggler-icon"></span>
				</button>
			</div>
		</div>
		{{-- Offcanvas --}}
		<div class="offcanvas offcanvas-end" style="width: 14rem;" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
			@if (file_exists(storage_path('installed.lock')))				
				<div class="offcanvas-header">
					<h5 class="offcanvas-title" id="offcanvasExampleLabel">{{ __('general.Menu') }}</h5>
					<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
				</div>
				<div class="offcanvas-body">
					@auth
					@if(Auth::user()->status == 'Enabled')
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
								{{ __('general.Car_Garage') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('cargarage.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('cargarage.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
							{{ __('general.Car_Service') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('carservice.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('carservice.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
							{{ __('general.Car_Expenses') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('carexpense.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('carexpense.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
							{{ __('general.Car_Shops') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('carshop.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('carshop.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
							{{ __('general.Car_Locations') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('carlocation.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('carlocation.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<button class="btn border-bottom dropdown-toggle text-start" style="width: 12rem;" type="button" data-bs-toggle="dropdown">
							{{ __('general.Alerts') }}
							</button>
							<ul class="dropdown-menu" style="width: 12rem;">
								<li><a class="dropdown-item text-center" href="{{ route('cronjob.index') }}">{{ __('general.View') }}</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-center" href="{{ route('cronjob.create') }}">{{ __('general.Create') }}</a></li>
							</ul>
						</div>
						<div class="dropdown mt-3">
							<a href="{{ route('type.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
							{{ __('general.Types') }}
							</a>
						</div>

						<!-- Description Status -->
						@if ($descstatus === 'Enabled')
						<a href="{{ url('/description') }}" class="btn border-bottom text-start mt-3" style="width: 12rem;" type="button">
						{{ __('general.Description') }}
						</a>       
						@else
						@endif
						<!-- Description Status -->
						@if ($docstatus === 'Enabled')
						<a href="{{ url('/documentation') }}" class="btn border-bottom text-start mt-3" style="width: 12rem;" type="button">
						{{ __('general.Documentation') }}
						</a>       
						@else
						@endif
						
						@if(Auth::user()->role == 'Admin')
						<div class="dropdown mt-3">
							<a href="{{ route('emaillog.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
								<div class="p-1">
									{{ __('general.Email_Logs') }}
								</div>
							</a>
						</div>
						<div class="dropdown mt-3">
							<a href="{{ route('useraction.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
								<div class="p-1">
									{{ __('general.UserAction') }}
								</div>
							</a>
						</div>
						<div class="dropdown mt-3">
							<a href="{{ route('setting.index') }}" class="btn border-bottom text-start" style="width: 12rem;" type="button">
							<span class="badge bg-dark" style="height: 1rem;" style="width: 1rem;"><img src="{{route('getIcon', ['settings-20.png'])}}"></img></span><div class="p-1">{{ __('general.Settings') }}</div></a>
						</div>            
						@else
						@endif
					@else
					@endif
					<div class="dropdown mt-3">
						<button class="btn  btn-outline-dark dropdown-toggle text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false">
							{{ Auth::user()->name }}
						</button>
						<ul class="dropdown-menu" style="width: 12rem;">
							<li><a class="dropdown-item text-center" href="{{ route('profile.edit') }}">{{ __('general.Profile') }}</a></li>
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
			@endif
		</div>
	</div>
</nav>