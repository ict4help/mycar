<!-- Modal -->
<div class="modal fade" id="carseviceModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('general.Car_Service') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
            <table class="table table-bordered table-striped">
                <tr><th>{{ __('general.Car_Name') }}</th>
                <td>{{ $carservice->carid }}</td></tr>
                <!-- <tr><th>{{__('general.Car_Model') }}</th>
                <td>{!! $carservice->carmodel !!}</td></tr> -->
                <tr><th>{{__('general.Car_Service_Shop_Name') }}</th>
                <td>{!! $carservice->servicename !!}</td></tr>
                <tr><th>{{__('general.Car_Service_Date') }}</th>
                <td>{!! $carservice->servicedate !!}</td></tr>
                <tr><th>{{__('general.Car_Service_Location') }}</th>
                <td>{!! $carservice->servicelocation !!}</td></tr>
                <tr><th>{{__('general.Car_Km') }}</th>
                <td>{!! $carservice->carodometer !!}</td></tr>
                <tr><th>{{__('general.Car_Km_Type') }}</th>
                <td>{!! $carservice->carodometertype !!}</td></tr>
                <tr><th>{{__('general.Car_Service_Type_Short') }}</th>
                <td>{!! $carservice->servicetype !!}</td></tr>
                <tr><th>{{__('general.Currency') }}</th>
                <td>{!! $carservice->currency !!}</td></tr>
                <tr><th>{{__('general.Car_Service_Cost') }}</th>
                <td>{!! $carservice->servicecost !!}</td></tr>
                <tr><th>{{__('general.Car_Service_Note') }}</th>
                <td>{!! $carservice->servicenote !!}</td></tr>
            </table>    
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
      </div>
    </div>
  </div>
</div>
