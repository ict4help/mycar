<div class="text-center text-success fs-4">{{ __('general.Settings') }}</div><hr>
	<div class="container shadow p-4 mt-2 bg-body-tertiary rounded">
		{!! Form::model($setting, ['method' => 'PUT', 'route' => ['setting.update', $setting->id]]) !!}
		<!-- <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
		@csrf
		@method('PUT') -->
		<div class="row">
			<div class="col-md-6">
				<div class="row">
					<div class="col-md-6">
						<!-- {{ __('general.App_Name') }} -->
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
							<label class="input-group-text text-success" for="appName">{{ __('general.App_Name_Form') }}</label>
							<input type="text" name="app_name" id="appName" value="{{ $setting->app_name }}" class="form-control" aria-label="appName" required="true">
						</div>
					</div>
					<div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
							<label class="input-group-text text-success" for="appEmail">{{ __('general.App_Email_Form') }}</label>
							<input type="text" name="app_email" id="appEmail" value="{{ $setting->app_email }}" class="form-control" aria-label="appName" required="true">
						</div>
					</div>
					<div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
							<label class="input-group-text text-success" for="appLink">{{ __('general.App_Link_Form') }}</label>
							<input type="text" name="app_link" id="appLink" value="{{ $setting->app_link }}" class="form-control" aria-label="appName" required="true" placeholder="http://...">
						</div>
					</div>
					<div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
		                    <label class="input-group-text text-success" for="statusPayPalDonation">{{ __('general.PayPal_Donation_Button_Status') }}</label>
		                    <select class="form-select" name="paypaldonation" id="statusPayPalDonation" aria-label="statusPayPalDonation" required>
		                        @php
		                            $paypaldonations = ['Enabled', 'Disabled'];
		                        @endphp
		                        @foreach ($paypaldonations as $paypaldonation1)
		                            <option value="{{ $paypaldonation1 }}" {{ $setting->paypaldonation === $paypaldonation1 ? 'selected' : '' }}>
		                                {{ __($paypaldonation1) }}
		                            </option>
		                        @endforeach            
		                    </select>
		                </div>
	                </div>
	                <div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
		                    <label class="input-group-text text-success" for="statusPolicyTerm">{{ __('general.Policy_Terms_Status') }}</label>
		                    <select class="form-select" name="policyterm" id="statusPolicyTerm" aria-label="statusPolicyTerm" required>
		                        @php
		                            $policyterms = ['Enabled', 'Disabled'];
		                        @endphp
		                        @foreach ($policyterms as $policyterms1)
		                            <option value="{{ $policyterms1 }}" {{ $setting->policyterm === $policyterms1 ? 'selected' : '' }}>
		                                {{ __($policyterms1) }}
		                            </option>
		                        @endforeach            
		                    </select>
		                </div>
	                </div>
	                <div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
		                    <label class="input-group-text text-success" for="statusRegistration">{{ __('general.Registration_Form_Status') }}</label>
		                    <select class="form-select" name="registrationstatus" id="statusRegistration" aria-label="statusRegistration" required>
		                        @php
		                            $registrationstatus2 = ['Enabled', 'Disabled'];
		                        @endphp
		                        @foreach ($registrationstatus2 as $registrationstatus1)
		                            <option value="{{ $registrationstatus1 }}" {{ $setting->registrationstatus === $registrationstatus1 ? 'selected' : '' }}>
		                                {{ __($registrationstatus1) }}
		                            </option>
		                        @endforeach            
		                    </select>
		                </div>
	                </div>
	                <div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
		                    <label class="input-group-text text-success" for="statusDesc">{{ __('general.Desc_Status') }}</label>
		                    <select class="form-select" name="descstatus" id="statusDesc" aria-label="statusDesc" required>
		                        @php
		                            $descstatus2 = ['Enabled', 'Disabled'];
		                        @endphp
		                        @foreach ($descstatus2 as $descstatus1)
		                            <option value="{{ $descstatus1 }}" {{ $setting->descstatus === $descstatus1 ? 'selected' : '' }}>
		                                {{ __($descstatus1) }}
		                            </option>
		                        @endforeach            
		                    </select>
		                </div>
	                </div>
	                <div class="col-md-6">
						<div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
		                    <label class="input-group-text text-success" for="statusDoc">{{ __('general.Doc_Status') }}</label>
		                    <select class="form-select" name="docstatus" id="statusDoc" aria-label="statusDoc" required>
		                        @php
		                            $docstatus2 = ['Enabled', 'Disabled'];
		                        @endphp
		                        @foreach ($docstatus2 as $docstatus1)
		                            <option value="{{ $docstatus1 }}" {{ $setting->docstatus === $docstatus1 ? 'selected' : '' }}>
		                                {{ __($docstatus1) }}
		                            </option>
		                        @endforeach            
		                    </select>
		                </div>
	                </div>
	            </div>
			</div>

			<div class="col-md-6">
				@include('settings.googleanalytic')
			</div>
		</div>		

			<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}" style="width: 100%;">
			<!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->

		<!-- </form> -->
		{!! Form::close() !!}
		
		<div class="row">
			<div class="col-md-12 mt-4">
			@include('settings.commands')
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 mt-4">
			@include('settings.user_table')
			</div>
		</div>

	</div>
</div>