@extends('layouts.app')

@section('content')

<title>{{ __('general.Car_Garage') }}</title>

    <div class="text-left px-4 fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-car-front-fill"></i> {{ __('general.Car_Garage')}} | {{ __('general.View') }}</b>
    </div><hr>

<div class="container shadow-lg border p-4">
    
    @if($carpicture)
    <div class="card" style="auto">
        <img src="{{ route('getCarImage', [$carpicture]) }}"></img>
    </div>
    @else
    @endif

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
                <div class="d-flex flex-wrap flex-lg-nowrap gap-4 car-gallery" data-carid="{{ $cargarage->id }}">
                    @foreach($carpics as $carpic)
                        <?php
                            //$filenamepic  = substr($cardocpic->carpicture, -44); // We remove the last 44 char and get the remained text
                            $filenamepic  = basename($carpic->carpicture); // This will return just the filenamepic portion (e.g., myimage.jpg)
                            // $isImage = strpos($filenamepic , '.png') || strpos($filenamepic , '.jpg') || strpos($filenamepic , '.jpeg');
                            $isImage = strpos($filenamepic , '.png') !== false || strpos($filenamepic , '.jpg') !== false || strpos($filenamepic , '.jpeg') !== false;
                        ?>
                        @if($isImage)
                            <div class="d-flex" data-id="{{ $carpic->id }}">
                                <a href="{{ route('getCarImage', [$filenamepic ]) }}" class="btn btn-sm btn-outline-success mt-2" target="_blank"><i class="bi bi-download"></i></a>
                                <img src="{{ route('getCarImage', [$filenamepic ]) }}" style="height: 4rem; width: 8rem; cursor: pointer;" class="img-thumbnail car-img" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="{{ route('getCarImage', [$filenamepic ]) }}">
                                
                                <!-- Delete -->
                                <form action="{{ route('carPic.delete', $carpic->id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this image?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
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
                <div class="d-flex flex-wrap flex-lg-nowrap gap-4">
                @foreach($cardocs as $cardoc)
                    @php 
                        // $filenamedoc = substr($cardoc->cardocument, -44); // We remove the last 44 char and get the remained text
                    $filenamedoc = basename($cardoc->cardocument); // This will return just the filenamedoc portion (e.g., myimage.jpg)
                        // $isDoc = strpos($filenamedoc, '.txt') || strpos($filenamedoc, '.pdf');
                        $isDoc = strpos($filenamedoc, '.txt') !== false || strpos($filenamedoc, '.pdf') !== false;
                    @endphp
                    @if($isDoc)
                    <div class="d-flex">
                        <a href="{{ route('getCarDoc',[$filenamedoc]) }}" class="btn btn-sm btn-outline-success" target="blank"><i class="bi bi-download border"></i>{{$cardoc->id}}</a>
                        <!-- delete -->
                        <form action="{{ route('carDoc.delete', $cardoc->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this file?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                    @endif
                @endforeach
                </div>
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
                const carPicId = draggedEl.getAttribute('data-id');

                if (!carPicId || !carid) {
                    console.error('Missing carPicId or carid');
                    return;
                }

                fetch(`${baseUrl}/cargarage/dragdefault/${carid}/${carPicId}`, {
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
                    console.log('Default CarPic updated:', data);
                    setTimeout(() => location.reload(), 300); // reload after 300ms delay
                })
                .catch(err => console.error('Fetch error:', err));
            }
        });
    });
</script>

@endsection