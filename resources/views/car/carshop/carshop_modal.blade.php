<!-- Modal -->
<div class="modal fade" id="carShopModal" tabindex="-1" aria-labelledby="carShopModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="carShopModalLabel">{{ __('general.Car_Service_Type') }} | {{ __('general.Create') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form enctype="multipart/form-data" method="POST" action="{{ route('carshop.store') }}">
			        @csrf

			    <div class="text-start">
			        <div class="row">
			            <div class="col-sm-12 mb-4">
			                <label class="input-group mb-1" for="shopName">{{ __('general.Car_Shop_Name') }}</label>
			                <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="shopName" class="form-control" aria-label="shopName" required>
			            </div>

			            <div class="col-sm-12 mb-4">
			                <label class="input-group mb-1" for="locationName">{{ __('general.Car_Location_Name') }}</label>
			                <div class="mb-4 input-group">
				                <select class="form-select" name="locationname" id="locationName" aria-label="locationName" required>
				                    <option value="" disabled selected>{{ __('general.Select') }}</option>
				                    @foreach($locationnames as $locationname) <option value="{{ $locationname->id }}">{{ $locationname->name }}</option>@endforeach
				                </select>
				                <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#carLocationModal"><i class="bi bi-plus-lg"></i></a></span>
                			</div>
			            </div>
			        </div>
			    </div>
			        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
			    </form>
			</div>
		</div>
	</div>
</div>
