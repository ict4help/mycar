<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- <title>{{ config('app.name', '') }}</title> -->
    <title>@yield('title', config('app.name'))</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @include('partials.stylesheets')
    
</head>
<body>

    <div class="container">
        <div class="row sticky-top">
            <div class="p-2" style="position: absolute; width: 100px;">
                <a href="{{ url('/') }}"><x-application-logo/></a>
            </div>
            <div class="rounded-2" style="background: #3F4E5E;">
                @include('partials.navigations')
            </div>
        </div>

        <!-- <main class="py-4"> -->
        <main>
            <div class="row">
                <div class="mt-3">
                    <div style="margin-left: 90px;">
                        <!-- Maintenance Mode -->
                        @if(isset($appMaintenanceStatus) && $appMaintenanceStatus === 'Enabled' && Auth::check() && Auth::user()->role == 'Admin')
                            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4" style="border-radius:0;">
                                <span>
                                    ⚠️ {{ __('general.Maintenance_Mode') }}
                                </span>
                                <form method="POST" action="{{ route('admin.maintenance.toggle') }}" class="no-change-detection">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-{{ $appMaintenanceStatus === 'Enabled' ? 'danger' : 'success' }}">
                                        {{ $appMaintenanceStatus === 'Enabled' ? 'Disable Maintenance' : 'Enable Maintenance' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                        @include('partials.messagess')
                    </div>
                    @yield('content')
                </div>
            </div>
            <div class="container">
                <div class="footer"><hr>
                    <a class="float-end" href="{{ url('/') }}">© {{date('Y')}} {{ $appname }}. {{ __('general.AllRightReserved') }}</a>
                </div>
            </div>
        </main>
    </div>
    @include('partials.javascripts')
  
</body>
</html>
