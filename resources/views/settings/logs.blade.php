<div id="site-logs" class="settings-panel">
    <div class="card">
        <div class="card-header">
            <div class="float-start">
                {{ __('general.Application') }} | {{ __('general.Logs') }}
            </div>
            <div class="float-end">
                <a href="{{route('updatecleanup')}}" class="btn btn-sm btn-success">{{ __('general.Cleanup_Logs') }}</a>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="logoSite">{{ __('Logs') }}</label>
                <textarea class="form-control" id="siteLogs" rows="15" style="overflow-y: scroll;" disabled>{{ $logs }}</textarea>
            </div>                            
        </div>
    </div>
</div>