@extends('layouts.app')

@section('content')

<title>{{ __('general.Description') }}</title>



<div class="text-left fs-4" style="margin-left: 90px;">
    <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Description')}}</b>
</div><hr>

<div class="container p-4">
    <div class="row gx-5">
        <strong>Manage cars, services, expenses, and monitor them in real time with our intuitive application.</strong>
        <ul>
            <li>Build on Laravel 10 Framework, PHP 8.2.26 and MySQL 9.1.0</li>
            <li>Full Source Code Included</li>
            <li>Credentials to log in - admin@admin.com/admin123456 | user@admin.com/user123456)</li>
            <li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li>
            <li><a href="https://mycardemo.allinsidemarket.eu/documentation" target="_blank">Documentation</a></li>
            <li><a href="https://youtu.be/ypiebMe7Jbs" target="_blank">Video</a></li>
        </ul>

        <hr>

        <h3>Demo</h3>

        <p>
            <a href="{{url('https://mycardemo.allinsidemarket.eu')}}" target="_blank">https://mycardemo.allinsidemarket.eu</a>
        </p>

        <h3>Description</h3>

        <p>
            <a href="{{url('documentation')}}" target="_blank">https://mycardemo.allinsidemarket.eu/documentation</a>
        </p>

        <h3>Features</h3>
        <hr>
        <ul>
            <li><strong>Home</strong> – Provides an overview of your cars, expenses... in a user-friendly interface.</li>
            <li><strong>Settings</strong> – Allows admin to customize system preferences.</li>
            <li><strong>Expenses</strong> – Manage your car expenses.</li>
            <li><strong>Locations</strong> – Manage shop location.</li>
            <li><strong>Services</strong> – Manage your car services.</li>
            <li><strong>Shop</strong> – Manage car shop.</li>
            <li><strong>Company</strong> – Provide details of your company.</li>
            <li><strong>Types</strong> – Setup the Types of car Expenses, Services...</li>
            <li><strong>Profile</strong> – Setup user details.</li>
            <li><strong>UsersAction</strong> – Overview of user activity.</li>
            <li><strong>Email Cron Job</strong> – Setup the Cron Job to Alert if a Car need attention (service...).</li>
        </ul>

        <hr>

        <h3><strong data-start="75" data-end="95">Important Notice</strong></h3><p data-start="99" data-end="545">✔ We highly recommend reviewing the demo before completing your purchase.<br data-start="172" data-end="175">✔ Due to the nature of digital products, refunds are not possible after download.<br data-start="256" data-end="259">✔ Need assistance? Contact us at <strong data-start="292" data-end="351"><a data-start="294" data-end="349" rel="noopener">https://helpdesk.allinsidemarket.eu</a></strong> with your license key.<br data-start="375" data-end="378">✔ Support inquiries may take up to <strong data-start="493" data-end="505">48 hours</strong> due time zone differences.</p>

        <p>Please check our video on <a href="https://youtu.be/ypiebMe7Jbs" target="_blank">VIDEO</a></p>
        <p>Check the demo on <a href="https://mycardemo.allinsidemarket.eu" target="_blank">DEMO</a></p>
        <p>You can thank to <a href="https://allinsidemarket.eu" target="_blank">Allinside Market Codes</a></p>
        <p>You can buy me a coffee <a href="https://buymeacoffee.com/allinside/extras" target="_blank">Allinside</a></p><a href="https://buymeacoffee.com/allinside/extras" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;" ></a>
    </div>
</div>
@stop