@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Garage')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">
    
    <div class="card" style="auto">
        <img src="{{ route('getCarImage', [$carpicture]) }}"></img>
    </div>

    <table class="table table-bordered table-striped shadow">
        <tr><th>{{ __('general.Car_Name') }}</th>
        <td>{{ $cargarage->name }}</td></tr>
        <!-- <tr><th>{{__('general.Car_Model') }}</th>
        <td>{!! $cargarage->carmodel !!}</td></tr> -->
        <tr><th>{{__('general.Car_Year') }}</th>
        <td>{!! $cargarage->caryear !!}</td></tr>
        <tr><th>{{__('general.Car_VIN') }}</th>
        <td>{!! $cargarage->carvin !!}</td></tr>
        <tr><th>{{__('general.Car_Odometer') }}</th>
        <td>{!! $cargarage->cargarageodometer !!}</td></tr>
        <tr><th>{{__('general.Car_Purchased_Date') }}</th>
        <td>{!! $cargarage->carpurchasedate !!}</td></tr>
        <tr><th>{{__('general.Car_Purchased_Price') }}</th>
        <td>{!! $cargarage->carpurchaseprice !!}</td></tr>
        <tr><th>{{__('general.Car_Fuel_Type') }}</th>
        <!-- <td>{!! $cargarage->carfueltype !!}</td></tr> -->
        <td>{!! $cargarage->CarFuelType['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Fuel_Unit') }}</th>
        <!-- <td>{!! $cargarage->carfuelunit !!}</td></tr> -->
        <td>{!! $cargarage->CarFuelUnit['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Car_Tank_Capacity') }}</th>
        <td>{!! $cargarage->cartankcapacity !!}</td></tr>
        <tr><th>{{__('general.Car_Image_Path') }}<p class="text-danger"><i>{{__('general.Drag_Car_Text') }}</i></p></th>
            <td>
                <div class="d-flex flex-wrap gap-2 car-gallery" data-carid="{{ $cargarage->id }}">
                    @foreach($cardocpics as $cardocpic)
                        <?php
                            //$value1 = substr($cardocpic->carpicture, -44); // We remove the last 44 char and get the remained text
                            $value1 = basename($cardocpic->carpicture); // This will return just the filename portion (e.g., myimage.jpg)
                            // $value2 = strpos($value1, '.png') || strpos($value1, '.jpg') || strpos($value1, '.jpeg');
                            $value2 = strpos($value1, '.png') !== false || strpos($value1, '.jpg') !== false || strpos($value1, '.jpeg') !== false;
                        ?>
                        @if($value2 !== false)
                            <div class="d-flex flex-column align-items-center car-item" data-id="{{ $cardocpic->id }}">
                                <img src="{{ route('getCarImage', [$value1]) }}" style="height: 4rem; width: 8rem; cursor: pointer;" class="img-thumbnail car-img" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="{{ route('getCarImage', [$value1]) }}">
                                <a href="{{ route('getCarImage', [$value1]) }}" class="btn btn-sm mt-2" target="_blank">Download</a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </td>
            <!-- Bootstrap Modal -->
            <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                  <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" style="max-height: 80vh;">
                  </div>
                </div>
              </div>
            </div>            
        </tr>
        <tr><th>{{__('general.Car_Document_Path') }}</th>
            <td>
                @foreach($cardocpics as $cardocpic)
                    <?php 
                        // $value1 = substr($cardocpic->cardocument, -44); // We remove the last 44 char and get the remained text
                    $value1 = basename($cardocpic->cardocument); // This will return just the filename portion (e.g., myimage.jpg)
                        // $value2 = strpos($value1, '.txt') || strpos($value1, '.pdf');
                        $value2 = strpos($value1, '.txt') !== false || strpos($value1, '.pdf') !== false;
                    ?>
                    @if($value2 !== false)
                        <a href="{{ route('getCarDoc',[$value1]) }}" class="btn btn-sm btn-outline-info" target="blank">Link{{$cardocpic->id}}</a>
                    @endif
                @endforeach
            </td>
        </tr>
        <tr><th>{{__('general.Car_Note_Short') }}</th>
        <td>{!! $cargarage->carnote !!}</td></tr>
        <tr><th>{{__('general.Created_By') }}</th>
        <td>{!! $cargarage->carGarageUserName['name'] ?? ''!!}</td></tr>
        <tr><th>{{__('general.Updated_By') }}</th>
        <td>{!! $cargarage->carGarageUpdatedUserName['name'] ?? ''!!}</td></tr>

    </table>

    <a href="{{ route('cargarage.index') }}" class="btn btn-outline-secondary text-dark shadow">{{ __('general.Cancel') }}</a>
    
</div>

@stop

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalImage = document.getElementById('modalImage');
        document.querySelectorAll('.car-img').forEach(img => {
            img.addEventListener('click', function () {
                const src = this.getAttribute('data-img-src');
                modalImage.src = src;
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const gallery = document.querySelector('.car-gallery');
        const carid = gallery.getAttribute('data-carid');
        const baseUrl = "{{ url('') }}";

        new Sortable(gallery, {
            animation: 150,
            onEnd: function (evt) {
                const draggedEl = evt.item; // dragged element
                const carDocId = draggedEl.getAttribute('data-id');

                if (!carDocId || !carid) {
                    console.error('Missing carDocId or carid');
                    return;
                }

                fetch(`${baseUrl}/cargarage/dragdefault/${carid}/${carDocId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({})
                })
                /*.then(res => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })*/
                .then(data => {
                    console.log('Default CarDoc updated:', data);
                    setTimeout(() => location.reload(), 300); // reload after 300ms delay
                })
                .catch(err => console.error('Fetch error:', err));
            }
        });
    });
</script>

@endsection