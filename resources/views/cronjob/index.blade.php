@extends('layouts.app')

@section('content')

@php
use Carbon\Carbon;
@endphp

<title>{{ __('general.CronJob') }}  {{ __('general.View') }}</title>

<div class="container">
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-info-circle"></i> {{ __('general.Alerts')}}</b>            
            <button class="btn btn-sm btn-dark text-white float-end">
                <a href="{{route('cronjob.create')}}">
                    <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
                </a>
            </button>
        </div><hr>

        <div class="p-3">
            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($cronjobs) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%">
                <thead>
                    <tr>
                        <th>{{ __('general.ID') }}</th>
                        <th>{{ __('general.Car_Name') }}</th>
                        <th>{{ __('general.Car_Service_Type') }}</th>
                        <th>{{ __('general.Period') }}</th>               
                        <th>{{ __('general.Interval') }}</th>
                        <th>{{ __('general.Remindbefore_Days') }}</th>
                        <th>{{ __('general.Lastrun_At') }}</th>
                        <th>{{ __('general.Created_By') }}</th>
                        <th>{{ __('general.Updated_By') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($cronjobs) > 0)
                        @foreach ($cronjobs as $cronjob)
                            <tr data-entry-id="{{ $cronjob->id }}">
                                <td>{!! $cronjob->id !!}</td>
                                <td>{!! $cronjob->car['name'] ?? ''!!}</td>
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $isAlert = false;

                                    if ($cronjob->service && $cronjob->service->carServiceType) {
                                        $serviceDate = \Carbon\Carbon::parse($cronjob->service->servicedate);
                                        $period = strtolower($cronjob->period);

                                        $nextDue = match ($period) {
                                            'day' => $serviceDate->copy()->addDays($cronjob->interval),
                                            'month' => $serviceDate->copy()->addMonths($cronjob->interval),
                                            'year' => $serviceDate->copy()->addYears($cronjob->interval),
                                        };

                                        $triggerDate = $nextDue->copy()->subDays($cronjob->remindbefore_days);

                                        $isAlert = $now >= $triggerDate && $now <= $nextDue;
                                    }
                                @endphp

                                <td class="{{ $isAlert ? 'bg-danger text-white' : '' }}">
                                    {!! $cronjob->service->carServiceType->name ?? '' !!}
                                </td>
                                <td>{{ __('general.' . ($cronjob->period)) }}</td>
                                <td>{!! $cronjob->interval !!}</td>
                                <td>{!! $cronjob->remindbefore_days !!}</td>
                                <td>{!! $cronjob->lastrun_at !!}</td>                       
                                <td>{!! $cronjob->userCreated['name'] ?? ''!!}</td>
                                <td>{!! $cronjob->userUpdated['name'] ?? ''!!}</td>
                                <td>
                                    <div class="input-group">
                                        <a href="{{ route('cronjob.show',[$cronjob->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                        <a href="{{ route('cronjob.edit',[$cronjob->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>
                                        <form method="POST" action="{{ route('cronjob.destroy',[$cronjob->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop

@section('javascript')
    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('cronjob.mass_destroy') }}';
    </script>
@endsection