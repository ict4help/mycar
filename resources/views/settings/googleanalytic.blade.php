<!-- {{ __('general.Google_Analytic') }} -->
<div class="card mb-3 shadow p-2 bg-body-tertiary rounded" style="width: 100%;">
    <div class="input-group">
        <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('general.Google_Analytic_Status') }}</label>
        <select class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus" required>
        @php
            $googleanalytics = ['Enabled', 'Disabled'];
        @endphp
        @foreach ($googleanalytics as $googleanalytic)
            <option value="{{ $googleanalytic }}" {{ $setting->googleanalyticstatus === $googleanalytic ? 'selected' : '' }}>
                {{ __($googleanalytic) }}
            </option>
        @endforeach            
        </select>
    </div>
    <label class="input-group-text text-success" for="googleAnalytic">{{ __('general.Google_Analytic_Code') }}</label>
    <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="13" class="form-control" placeholder="{{ __('general.Google_Analytic_Code_Placeholder') }}" aria-label="googleAnalytic">{{ $setting->googleanalytic }}</textarea>
</div>