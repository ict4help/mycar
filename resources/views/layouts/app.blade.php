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

    <!-- Google Analytic Scripts -->
    <?php  
        use App\Models\Setting;
        $googleanalyticstatus1 = Setting::orderBy('id', 'desc')->value('googleanalyticstatus');
        $googleAnalytic = Setting::orderBy('id', 'desc')->value('googleanalytic');

    ?>

    @if ($googleanalyticstatus1 == 'Enabled')
    
       <?php echo($googleAnalytic); ?>
       
    @else
    @endif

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
                    <!-- Policy & Terms Show Status -->
                    <?php  
                        // use App\Models\Setting; // Is already in use above
                        $policytermstatus = Setting::orderBy('id', 'desc')->value('policyterm');
                    ?>
                    @if ($policytermstatus === 'Enabled')        
                        <div class="float-start">
                            <button type="button" class="btn text-secondary" data-bs-toggle="modal" data-bs-target="#modalPolicy">{{__('general.Policy')}}</button>
                            <button type="button" class="btn text-secondary" data-bs-toggle="modal" data-bs-target="#modalTermEN">{{__('general.Term')}}</button>
                            <a href="https://european-union.europa.eu/cookies_ro" class="btn text-secondary" target="_blank">{{__('general.Cookies')}}</a>
                            <a href="mailto:{{ __('general.App_Email') }}" class="btn text-secondary" target="_blank">{{ __('general.ContactUs') }}</a>
                            @include('policy') @include('term_en')
                        </div>           
                    @else
                    @endif                    
                    <a class="float-end" href="{{ url('/') }}">© {{date('Y')}} {{ __('general.App_Name') }}. {{ __('general.AllRightReserver') }}</a>
                </div>
            </div>
        </main>
    </div>
    @include('partials.javascripts')
  
</body>
</html>
