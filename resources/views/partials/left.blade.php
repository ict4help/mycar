<!-- <div class="container-fluid text-center">
	<div class="row align-items-center">
		<div class="col">
			<a href="{{ route('cargarage.index') }}"><img height="80" width="80" src="logo/car_garage11.png" class="rounded mx-auto d-block" alt="..."></a>
			<a href="{{ route('cargarage.create') }}"><img height="80" width="80" src="logo/car_registration11.png" class="rounded mx-auto d-block" alt="..."></a>
			<a href="#"><img height="80" width="80" src="logo/car_expense11.png" class="rounded mx-auto d-block" alt="..."></a>
			<a href="#"><img height="80" width="80" src="logo/car_service11.png" class="rounded mx-auto d-block" alt="..."></a>
		</div>
	</div>
</div> -->

<div class="row g-3">
	<div class="col">
		<div class="dropdown">
		    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			   	Car Garage
			</button>
		    <ul class="dropdown-menu">
		      <li><a class="dropdown-item" href="{{ route('cargarage.index') }}">{{ __('View') }}</a></li>
		      <li><hr class="dropdown-divider"></li>
		      <li><a class="dropdown-item" href="{{ route('cargarage.create') }}">{{ __('Create') }}</a><li>
		    </ul>
		</div>
	</div>

	<div class="col">
		<div class="dropdown">
		    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			   	Car Garage
			</button>
		    <ul class="dropdown-menu">
		      <li><a class="dropdown-item" href="{{ route('cargarage.index') }}">{{ __('View') }}</a></li>
		      <li><hr class="dropdown-divider"></li>
		      <li><a class="dropdown-item" href="{{ route('cargarage.create') }}">{{ __('Create') }}</a></li>
		    </ul>
		</div>
	</div>
</li>