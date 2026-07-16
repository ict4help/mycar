<div class="card shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b><i class="bi bi-people-fill"></i> {{ __('general.Users')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('user.create')}}">
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
    </div><hr>

    <div class="p-3">
        <table id="exampleUserTable" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.Email') }}</th>
                    <th>{{ __('general.Role') }}</th>                    
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($users) > 0)
                    @foreach ($users as $user)
                        <tr data-entry-id="{{ $user->id }}">
                            <td>{!! $user->id !!}</td>
                            <td>{!! $user->name !!}</td>
                            <td>{!! $user->email !!}</td>
                            <td>{!! $user->role !!}</td>
                            @if ($user->status == 'Enabled')                                                        
                            <td>{!! __('general.' . $user->status) !!}</td>
                            @else
                            <td class="bg-danger text-white">{!! $user->status !!}</td>
                            @endif
                            <td>
                                <button
                                  type="button" class="btn btn-sm btn-outline-success edit-user-btn" data-url="{{ route('user.editModal', $user->id) }}" data-email="{{ $user->email }}">
                                  {{__('general.Edit')}}
                                </button>
                                <form method="POST" action="{{ route('user.destroy',[$user->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');" class="no-change-detection">
                                    @csrf
                                    @method ('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{__('general.Delete')}}</button>
                                </form>
                            </td>
                        </tr>                        
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Reusable Modal (NO FORM HERE) -->
<div class="modal fade" id="userModalTable" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="userModalContent">
            <!-- Modal content will be injected here -->
            @include('settings.user_modal')
        </div>
    </div>
</div>

