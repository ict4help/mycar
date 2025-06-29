@extends('layouts.app')

@section('content')

<title>{{__('general.MyProfile')}}</title>

<div class="container p-2 mt-2">
  <div class="row justify-content-sm-center gx-5">
    <div class="card" style="width: 26rem;">
      <div class="card-header bg-white">{{__('general.Profile_Information')}}</div>
        <div class="card-body">	                    
          @include('profile.partials.update-profile-information-form')
        </div>
      </div>&nbsp;

  	<div class="card" style="width: 26rem;">
      <div class="card-header bg-white">{{__('general.Password_Information')}}</div>
        <div class="card-body">	                    
          @include('profile.partials.update-password-form')
        </div>
      </div>&nbsp;

  	<div class="card" style="width: 26rem;">
      <div class="card-header bg-white">{{__('general.Account_Deletion_Information')}}</div>
        <div class="card-body">	                    
          @include('profile.partials.delete-user-form')
        </div>
      </div>&nbsp;
  	</div>
  </div>
</div>

@endsection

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
  ['email', 'update_password_password', 'update_password_password_confirmation'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection