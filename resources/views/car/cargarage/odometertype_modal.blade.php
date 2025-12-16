<!-- Modal -->
<div class="modal fade" id="carodometerTypeModal" tabindex="-1" aria-labelledby="carodometerTypeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="carodometerTypeModalLabel">{{ __('general.Car_Odometer_Type') }} | {{ __('general.Create') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form enctype="multipart/form-data" method="POST" action="{{ route('cargarageOdometerType.store') }}" style="display: inline;">
                    @csrf
                    <div class="mb-1 form-group">
                        <div class="mb-1 form-group">
                            <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="carodometertypesName" class="form-control" aria-label="carodometertypesName" placeholder="{{ __('general.Car_Odometer_Type_Placeholder') }}" required>
                        </div>
                        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                    </div>
                </form>
			</div>
		</div>
	</div>
</div>
