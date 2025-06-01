<!-- Modal -->
<div class="modal fade" id="carexpenseModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('general.Car_Expenses') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
            <table class="table table-bordered table-striped">
                <tr><th>{{ __('general.Car_Name') }}</th>
                <td>{{ $carexpense->carid }}</td></tr>
                <!-- <tr><th>{{__('general.Car_Model') }}</th>
                <td>{!! $carexpense->carmodel !!}</td></tr> -->
                <tr><th>{{__('general.Car_Expense_Shop_Name') }}</th>
                <td>{!! $carexpense->shopname !!}</td></tr>
                <tr><th>{{__('general.Car_Expense_Date') }}</th>
                <td>{!! $carexpense->shopdate !!}</td></tr>
                <tr><th>{{__('general.Car_Expense_Location') }}</th>
                <td>{!! $carexpense->shoplocation !!}</td></tr>
                <tr><th>{{__('general.Car_Km') }}</th>
                <td>{!! $carexpense->carodometer !!}</td></tr>
                <tr><th>{{__('general.Car_Km_Type') }}</th>
                <td>{!! $carexpense->carodometertype !!}</td></tr>
                <tr><th>{{__('general.Car_Expense_Type') }}</th>
                <td>{!! $carexpense->expensestype !!}</td></tr>
                <tr><th>{{__('general.Currency') }}</th>
                <td>{!! $carexpense->currency !!}</td></tr>
                <tr><th>{{__('general.Car_Expense_Cost') }}</th>
                <td>{!! $carexpense->expensescost !!}</td></tr>
                <tr><th>{{__('general.Car_Expense_Note') }}</th>
                <td>{!! $carexpense->expensesnote !!}</td></tr>
            </table>    
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
      </div>
    </div>
  </div>
</div>
