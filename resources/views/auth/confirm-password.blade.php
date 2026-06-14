@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mt-4">
        <div class="row justify-content-center mt-4">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #3F4E5E;">
                        {{ __('general.2FA_Confirm_Password') }}
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <!-- Password -->
                        <div class="row p-3 mb-3">
                            <label class="form-label">{{ __('general.Password') }}</label>
                            <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="card-footer">
                            <div class="row">
                                <div class="col text-center">
                                    <button type="submit" class="btn btn btn-md btn-success">
                                        {{ __('general.Confirm') }}
                                    </button>
                                </div>
                            </div>                    
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
