@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.User')}} | {{ __('general.Create') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('user.store') }}">
        @csrf

    <div class="text-start">
        <div class="row">
            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ old('name') }}" id="userName" class="form-control" aria-label="userName" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userRole">{{ __('general.Role') }}</label>
                <select class="form-select" name="role" value="{{ old('role') }}" id="userRole" aria-label="userRole" required="true">
                    <option value="Admin">{{ __('general.User_Role_Admin') }}</option>
                    <option value="User">{{ __('general.User_Role_User') }}</option>
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userState">{{ __('general.User_State') }}</label>
                <select class="form-select" name="userstate" value="{{ old('userstate') }}" id="userState" aria-label="userState" required="true">
                    <option value="NC">{{ __('general.User_State_NC') }}</option>
                    <option value="C">{{ __('general.User_State_C') }}</option>
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" value="{{ old('status') }}" id="userStatus" aria-label="userStatus" required="true">
                    <option value="Enabled">{{ __('general.Enabled') }}</option>
                    <option value="Disabled">{{ __('general.Disabled') }}</option>
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="form-label mb-1" for="userEmail">{{ __('general.Email') }}</label>
                <input type="text" name="email" minlength="6" maxlength="45" id="userEmail" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="userLicense">{{ __('general.License') }}</label>
                <input type="text" name="userlicense" minlength="0" maxlength="10" value="{{ old('userlicense') }}" id="userLicense" class="form-control" aria-label="userLicense" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="input-group mb-1" for="userLanguage">{{ __('general.Language') }}</label>
                <input type="text" name="language" minlength="0" maxlength="10" value="{{ old('language') }}" id="userLanguage" class="form-control" aria-label="userLanguage" placeholder="{{ __('en, ro...') }}" required>
            </div>

            <div class="col-sm-4 mb-4">
                <label class="form-label mb-1" for="userPassword">{{ __('general.Password') }}</label>
                <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" title="{{ __('general.No_Space') }}" id="userPassword" class="form-control" aria-label="userPassword" placeholder="{{ __('general.No_Space') }}" required>
            </div>

            <div class="col-sm-4 mb-4 form-group">
                <label class="form-label mb-1" for="passwordConfirm">{{ __('general.Confirm_Password') }}</label>
                <input id="passwordConfirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

        </div>
    </div>
        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
        <!-- <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
    </form>

</div>
@stop

@section('javascripts')
    <script>
      ['userEmail', 'userPassword', 'passwordConfirm'].forEach(function(id) {
        document.getElementById(id).addEventListener('keypress', function(e) {
          if (e.key === ' ') {
            e.preventDefault();
          }
        });
      });
    </script>
@endsection