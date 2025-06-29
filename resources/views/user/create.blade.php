@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-person-lines-fill"></i> {{ __('general.User')}} | {{ __('general.Create') }}</b>
        </div><hr>

    {!! Form::open(['method' => 'POST', 'route' => ['user.store'], 'files' => true,]) !!}
    <!-- <form enctype="multipart/form-data" method="POST" action="{{ route('user.store') }}">
        @csrf -->

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4 form-group">
                {!! Form::label('name', __('general.Name'), ['class' => 'control-label']) !!}
                {!! Form::text('name', null, ['class' => 'form-control', 'required' => 'true']) !!}
                <p class="help-block"></p>
                @if($errors->has('name'))
                    <p class="help-block">
                        {{ $errors->first('name') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('role', __('general.Role'), ['class' => 'control-label']) !!}
                {!! Form::select('role', ['Admin' => __('general.User_Role_Admin'), 'User' => __('general.User_Role_User')], null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Selection')]) !!}
                <p class="help-block"></p>
                @if($errors->has('role'))
                    <p class="help-block">
                        {{ $errors->first('role') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('userstate', __('general.User_State'), ['class' => 'control-label']) !!}
                {!! Form::select('userstate', ['NC' => __('general.User_State_NC'), 'C' => __('general.User_State_C')], null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Selection')]) !!}
                <p class="help-block"></p>
                @if($errors->has('userstate'))
                    <p class="help-block">
                        {{ $errors->first('userstate') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('status', __('general.Status'), ['class' => 'control-label']) !!}
                {!! Form::select('status', ['Enabled' => __('general.Enabled'), 'Disabled' => __('general.Disabled')], null, ['class' => 'form-control', 'required' => 'true', 'placeholder' => __('general.Selection')]) !!}
                <p class="help-block"></p>
                @if($errors->has('status'))
                    <p class="help-block">
                        {{ $errors->first('status') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('email', __('general.Email'), ['class' => 'control-label']) !!}
                {!! Form::text('email', null, ['class' => 'form-control', 'required' => 'true']) !!}
                <p class="help-block"></p>
                @if($errors->has('email'))
                    <p class="help-block">
                        {{ $errors->first('email') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('userlicense', __('general.License'), ['class' => 'control-label']) !!}
                {!! Form::text('userlicense', null, ['class' => 'form-control', 'placeholder' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('userlicense'))
                    <p class="help-block">
                        {{ $errors->first('userlicense') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('language', __('general.Language'), ['class' => 'control-label']) !!}
                {!! Form::text('language', null, ['class' => 'form-control', 'placeholder' => 'en, ro... (only vailable on app)']) !!}
                <p class="help-block"></p>
                @if($errors->has('language'))
                    <p class="help-block">
                        {{ $errors->first('language') }}
                    </p>
                @endif
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('password', __('general.Password'), ['class' => 'control-label']) !!}
                <input id="password" type="password" minlength="6" maxlength="20" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>

            <div class="col-sm-6 mb-4 form-group">
                {!! Form::label('password', __('general.Confirm_Password'), ['class' => 'control-label']) !!}
                <input id="password-confirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

        </div>
    </div>

        {!! Form::submit( __('general.Save'), ['class' => 'btn btn-success']) !!}
        <a href="{{ route('setting.index') }}" class="btn btn-danger">{{ __('general.Cancel') }}</a>
    {!! Form::close() !!}
    <!-- </form> -->

</div>
@stop

@section('javascripts')
<!-- Prevent typing space under input field -->
<!-- This is for one element -->
<!-- <script>
  document.getElementById('userPassword').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  ['email', 'password', 'password-confirm'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection