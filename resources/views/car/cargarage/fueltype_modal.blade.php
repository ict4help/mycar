<!-- Modal -->
<div class="modal fade" id="carFuelTypeModal" tabindex="-1" aria-labelledby="carFuelTypeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="carFuelTypeModalLabel">{{ __('general.Car_Fuel_Type') }} | {{ __('general.Create') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form enctype="multipart/form-data" method="POST" action="{{ route('cargarageFuelType.store') }}" style="display: inline;">
	            	@csrf
	                <div class="mb-1 form-group">
	                    <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="name" class="form-control" aria-label="name" placeholder="{{ __('general.Car_Fuel_Type_Placeholder') }}" required>
	                </div>
	                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
	            </form>
			</div>
		</div>
	</div>
</div>
