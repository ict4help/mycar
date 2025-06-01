<div class="card shadow">
    <div class="card-body">

        <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $user->id) }}" style="display: inline;">
        @csrf
        @method('PUT')
        <!-- <div class="modal fade" id="userModal{{$user->id}}" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true"> -->
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="userModalLabel">{{__('general.User')}} | {{__('general.Edit')}}</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="row modal-body">
                        <div class="col-12 mb-4 form-group">
                            <label class="input-group-text text-success" for="userName">{{__('general.Name')}}</label>
                            <input type="text" name="name" id="userName" value="{{$user->name}}" class="form-control" aria-label="userName">
                        </div>
                        <div class="col-12 mb-4 form-group">
                            <label class="input-group-text text-success" for="UserEmail">{{__('general.Email')}}</label>
                            <input type="text" name="useremail" id="UserEmail" value="{{$user->email}}" class="form-control" aria-label="UserEmail">
                        </div>
                        <div class="col-12 mb-4 form-group">
                            <label class="input-group-text text-success" for="UserState">{{__('general.User_State')}}</label>
                            {!! Form::select('userstate', ['NC' => __('general.User_State_NC'), 'C' => __('general.User_State_C')], old('userstate', $user->userstate), ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
                        </div>
                        <div class="col-12 mb-4 form-group">
                            <label class="input-group-text text-success" for="UserLicense">{{__('general.License')}}</label>
                            <input type="text" name="userlicense" id="UserLicense" value="{{$user->userlicense}}" class="form-control" aria-label="UserLicense">
                        </div>
                        <div class="col-6 mb-4 form-group">
                            <label class="input-group-text text-success" for="UserRole">{{__('general.Role')}}</label>
                            {!! Form::select('role', ['Admin' => __('general.User_Role_Admin'), 'User' => __('general.User_Role_User')], old('role', $user->role), ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
                        </div>
                        <div class="col-6 mb-4 form-group">
                            <label class="input-group-text text-success" for="UserStatus">{{__('general.Status')}}</label>
                            {!! Form::select('status', ['Enabled' => __('general.Enabled'), 'Disabled' => __('general.Disabled')], old('role', $user->status), ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
                        </div>
                        <input type="submit" class="btn btn-sm btn-success" name="submit" value="Update">
                    </div>
                </div>
            </div>
        <!-- </div> -->
        </form> 
    </div>
</div>