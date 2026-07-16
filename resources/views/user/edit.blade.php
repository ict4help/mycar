@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.User')}} | {{ __('general.Edit') }}</b>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $user->id) }}" class="no-change-detection">
        @csrf
        @method('PUT')

        <div class="text-start">
            <div class="row">
                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
                    <input type="text" name="name" maxlength="45" value="{{ old('name', $user->name ?? '') }}" id="userName" class="form-control" aria-label="userName" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userRole">{{ __('general.Role') }}</label>
                    @if(Auth::user()->role == 'Admin')
                    <select class="form-select" name="role" id="profileRole" aria-label="profileRole">
                        @php
                            $role2 = ['Admin', 'User'];
                        @endphp
                        @foreach ($role2 as $role1)
                            <option value="{{ $role1 }}" {{ $user->role === $role1 ? 'selected' : '' }}>{{ __('general.' . $role1) }}</option>
                        @endforeach            
                    </select>
                    @else
                        <input type="text" name="role" value="{{ old('role', $user->role ?? '') }}" id="profileRole" class="form-control" aria-label="profileRole" readonly>
                    @endif
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                    @if(Auth::user()->role == 'Admin')
                    <select class="form-select" name="status" id="profileStatus" aria-label="profileStatus">
                        @php
                            $status2 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status2 as $status1)
                            <option value="{{ $status1 }}" {{ $user->status === $status1 ? 'selected' : '' }}>{{ __('general.' . $status1) }}</option>
                        @endforeach            
                    </select>
                    @else
                        <input type="text" name="status" value="{{ old('status', $user->status ?? '') }}" id="profileStatus" class="form-control" aria-label="profileStatus" readonly>
                    @endif
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="form-label mb-1" for="userEmail">{{ __('general.Email') }}</label>
                    <input type="text" name="email" minlength="6" maxlength="45" id="userEmail" value="{{ old('email', $user->email ?? '') }}" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userLanguage">{{ __('general.Language') }}</label>
                    <input type="text" name="language" minlength="0" maxlength="10" value="{{ old('language', $user->language ?? '') }}" id="userLanguage" class="form-control" aria-label="userLanguage" placeholder="{{ __('en, ro...') }}" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="form-label mb-1" for="userPassword">{{ __('general.Password') }}</label>
                    <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" title="{{ __('general.No_Space') }}" id="userPassword" class="form-control" aria-label="userPassword" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

                <div class="col-sm-12 mb-4 form-group">
                    <label class="form-label mb-1" for="passwordConfirm">{{ __('general.Confirm_Password') }}</label>
                    <input id="passwordConfirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

            </div>
        </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Update') }}">
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">{{ __('general.BACK') }}</a>
            <a href="{{ route('home') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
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