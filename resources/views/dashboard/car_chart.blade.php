<div class="col-md-6 mb-4">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-dark text-white">
            <span>{{ __('general.Odometer_Last_Six_Months') }}</span>   
            <button id="downloadOdometerPngChart" class="btn btn-xs btn-outline-light float-end">
                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
            </button>
            <button id="downloadOdometerPdfChart" class="btn btn-xs btn-outline-light float-end">
              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
          </button>
        </div>
        <div class="card-body">
            <canvas id="odometerChart" style="height: 400px;"></canvas>
        </div>
    </div>
</div>

<div class="col-md-6 mb-4">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-dark text-white">
            <span>{{ __('general.Expenses_Last_Six_Months') }}</span>   
            <button id="downloadExpensesPngChart" class="btn btn-xs btn-outline-light float-end">
                <i class="bi bi-download"></i> {{ __('general.Download_PNG') }}
            </button>
            <button id="downloadExpensesPdfChart" class="btn btn-xs btn-outline-light float-end">
              <i class="bi bi-file-earmark-pdf"></i> {{ __('general.Download_PDF') }}
          </button>
        </div>
        <div class="card-body">
            <canvas id="expensesChart" style="height: 400px;"></canvas>
        </div>
    </div>
</div>