<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', '') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @php
        use Illuminate\Support\Facades\Schema;
        use Illuminate\Support\Facades\DB;

        $appname = null;
        $policytermstatus = null;
        $descstatus = null;
        $docstatus = null;

        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            try {
                if (Schema::hasTable('settings')) {
                    $appname = DB::table('settings')->orderBy('id', 'desc')->value('app_name');
                    $policytermstatus = DB::table('settings')->orderBy('id', 'desc')->value('policyterm');
                    $descstatus = Setting::orderBy('id', 'desc')->value('descstatus');
                    $docstatus = Setting::orderBy('id', 'desc')->value('docstatus');
                }
            } catch (\Exception $e) {
                // Optional: log the error or handle silently
                $appname = null;
                $policytermstatus = null;
                $descstatus = null;
                $docstatus = null;
            }
        }
    @endphp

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
                        @include('partials.messagess')
                    </div>
                    @yield('content')
                </div>
            </div>
            <div class="container">
                <div class="footer"><hr>
                    <a class="float-end" href="{{ url('/') }}">© {{date('Y')}} {{ $appname }}. {{ __('general.AllRightReserver') }}</a>
                </div>
            </div>
        </main>
    </div>
    @include('partials.javascripts')
  
</body>
</html>
