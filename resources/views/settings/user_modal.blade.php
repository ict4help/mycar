<div class="card shadow">
    <div class="card-body">

        <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $user->id) }}" class="no-change-detection">
        @csrf
        @method('PUT')

        <div class="text-start">
            <div class="row">
                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
                    <input type="text" name="name" maxlength="45" value="{{ old('name', $user->name ?? '') }}" id="userName" class="form-control" aria-label="userName" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userRole">{{ __('general.Role') }}</label>
                    <select class="form-select" name="role" id="userRole" aria-label="userRole" required>
                        @php
                            $role2 = ['Admin', 'User'];
                        @endphp
                        @foreach ($role2 as $role1)
                            <option value="{{ $role1 }}" {{ $user->role === $role1 ? 'selected' : '' }}>{{ __($role1) }}</option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userState">{{ __('general.User_State') }}</label>
                    <select class="form-select" name="userstate" id="userState" aria-label="userState" required>
                        @php
                            $userstate2 = ['NC', 'C'];
                        @endphp
                        @foreach ($userstate2 as $userstate1)
                            <option value="{{ $userstate1 }}" {{ $user->userstate === $userstate1 ? 'selected' : '' }}>{{ __($userstate1) }}</option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                    <select class="form-select" name="status" id="userStatus" aria-label="userStatus" required>
                        @php
                            $status2 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status2 as $status1)
                            <option value="{{ $status1 }}" {{ $user->status === $status1 ? 'selected' : '' }}>{{ __('general.' . $status1) }}</option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="form-label mb-1" for="userEmail">{{ __('general.Email') }}</label>
                    <input type="text" name="email" minlength="6" maxlength="45" id="userEmail" value="{{ old('email', $user->email ?? '') }}" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userLicense">{{ __('general.License') }}</label>
                    <input type="text" name="userlicense" minlength="0" maxlength="10" value="{{ old('userlicense', $user->userlicense ?? '') }}" id="userLicense" class="form-control" aria-label="userLicense" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="input-group mb-1" for="userLanguage">{{ __('general.Language') }}</label>
                    <input type="text" name="language" minlength="0" maxlength="10" value="{{ old('language', $user->language ?? '') }}" id="userLanguage" class="form-control" aria-label="userLanguage" placeholder="{{ __('en, ro...') }}" required>
                </div>

                <div class="col-sm-12 mb-4">
                    <label class="form-label mb-1" for="userPassword">{{ __('general.Password') }}</label>
                    <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" title="{{ __('general.No_Space') }}" id="userPassword" class="form-control" aria-label="userPassword" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

                <div class="col-sm-12 mb-4 form-group">
                    <label class="form-label mb-1" for="passwordConfirm">{{ __('general.Confirm_Password') }}</label>
                    <input id="passwordConfirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
                </div>

            </div>
        </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
            <!-- <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->
        </form>
    </div>
</div>