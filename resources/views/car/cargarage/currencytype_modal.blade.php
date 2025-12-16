<!-- Modal -->
<div class="modal fade" id="carCurrencyTypeModal" tabindex="-1" aria-labelledby="carCurrencyTypeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="carCurrencyTypeModalLabel">{{ __('general.Currency') }} | {{ __('general.Create') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form enctype="multipart/form-data" method="POST" action="{{ route('cargarageCurrencyType.store') }}" style="display: inline;">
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
			</div>
		</div>
	</div>
</div>
