@extends('layouts.app')

@section('content')

<title>{{ __('general.profile') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-people-fill"></i> {{ __('general.Profile')}} | {{ __('general.Edit') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <div class="text-start">
            <div class="row">
                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="profileName">{{ __('general.Name') }}</label>
                    <input type="text" name="name" maxlength="45" value="{{ old('name', $profile->name ?? '') }}" id="profileName" class="form-control" aria-label="profileName" required>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="form-label mb-1" for="profileEmail">{{ __('general.Email') }}</label>
                    <input type="text" name="email" minlength="6" maxlength="45" id="profileEmail" value="{{ old('email', $profile->email ?? '') }}" class="form-control" aria-label="profileEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="profileRole">{{ __('general.Role') }}</label>
                    <select class="form-select" name="role" id="profileRole" aria-label="profileRole" disabled>
                        @php
                            $role2 = ['Admin', 'User'];
                        @endphp
                        @foreach ($role2 as $role1)
                            <option value="{{ $role1 }}" {{ $profile->role === $role1 ? 'selected' : '' }}>{{ __($role1) }}</option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="profileState">{{ __('general.User_State') }}</label>
                    <select class="form-select" name="userstate" id="profileState" aria-label="profileState" required>
                        @php
                            $profilestate2 = ['NC', 'C'];
                        @endphp
                        @foreach ($profilestate2 as $profilestate1)
                            <option value="{{ $profilestate1 }}" {{ $profile->profilestate === $profilestate1 ? 'selected' : '' }}>{{ __($profilestate1) }}</option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="profileStatus">{{ __('general.Status') }}</label>
                    <select class="form-select" name="status" id="profileStatus" aria-label="profileStatus" disabled>
                        @php
                            $status2 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status2 as $status1)
                            <option value="{{ $status1 }}" {{ $profile->status === $status1 ? 'selected' : '' }}>{{ __('general.' . $status1) }}</option>
                        @endforeach            
                    </select>
                </div>                

                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="userLicense">{{ __('general.License') }}</label>
                    <input type="text" name="userlicense" minlength="0" maxlength="10" value="{{ old('userlicense', $profile->userlicense ?? '') }}" id="userLicense" class="form-control" aria-label="userLicense" required>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="input-group mb-1" for="profileLanguage">{{ __('general.Language') }}</label>
                    <input type="text" name="language" minlength="0" maxlength="10" value="{{ old('language', $profile->language ?? '') }}" id="profileLanguage" class="form-control" aria-label="profileLanguage" placeholder="{{ __('en, ro...') }}" required>
                </div>

                <div class="col-sm-4 mb-4">
                    <label class="form-label mb-1" for="profilePassword">{{ __('general.Password') }}</label>
                    <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" title="{{ __('general.No_Space') }}" id="profilePassword" class="form-control" aria-label="profilePassword" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

                <div class="col-sm-4 mb-4 form-group">
                    <label class="form-label mb-1" for="passwordConfirm">{{ __('general.Confirm_Password') }}</label>
                    <input id="passwordConfirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

            </div>
        </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>

</div>

@endsection

@section('javascripts')
<script>
  ['profileName', 'profileEmail', 'profilePassword', 'passwordConfirm'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection