@extends('layouts.app')

@section('content')
<div class="container">    
    <div class="row mt-4">
        <div class="row justify-content-center mt-4">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #3F4E5E;">
                        {{ __('general.Register') }}
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('general.Name') }}</label>

                            <div class="col-md-8">
                                <input id="name" type="text" minlength="6" maxlength="55" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('general.Only_Letters_Allowed') }}">

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- State -->
                        <div class="row mb-3">
                            <label for="userstate" class="col-md-4 col-form-label text-md-end">{{ __('general.User_State') }}</label>

                            <div class="col-md-8">
                                {!! Form::select('userstate', ['NC' => __('general.User_State_NC'), 'C' => __('general.User_State_C')], null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Selection')]) !!}
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('general.Email') }}</label>

                            <div class="col-md-8">
                                <input id="email" type="email" minlength="6" maxlength="55" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('general.Password') }}</label>

                            <div class="col-md-8">
                                <input id="password" type="password" minlength="6" maxlength="20" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('general.Confirm_Password') }}</label>

                            <div class="col-md-8">
                                <input id="password-confirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <div class="row">
                            <button type="submit" class="btn btn-md">
                                {{ __('general.Register') }}
                            </button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection