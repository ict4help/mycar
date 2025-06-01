<!-- <img height="150" id="svg_2" width="250" x="10" y="10" src="myfiles/uploads/logo/logo.png" class="mx-auto d-block" alt="..."> -->
@if(Schema::hasTable('settings'))
<img height="90" width="90" src="{{route('getLogo', 'allinside_mycar_logo_into_512.png')}}" class="rounded-pill" alt="MyCar">
@endif