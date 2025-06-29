<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('general.Profile_Update') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('general.Profile_Update_Text') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('general.Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('general.Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('general.Email_Verification_Text') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('general.Email_Verification_Resend_Text') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('general.Email_Verification_Send_Text') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="row">
            <div class="col-6">
                <x-input-label for="userstate" :value="__('general.User_State')" />
                <!-- <x-text-input id="userstate" class="block mt-1 w-full" type="text" name="userstate" :value="old('userstate', $user->userstate)" required autofocus autocomplete="userstate" /> -->
                {!! Form::select('userstate', ['NC' => __('general.User_State_NC'), 'C' => __('general.User_State_C')], old('userstate', $user->userstate), ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
                <x-input-error :messages="$errors->get('userstate')" class="mt-2" />
            </div>

            <div class="col-6">
                <x-input-label for="role_id" :value="__('general.User_Role')" />
                @if(Auth::user()->role === 'Admin')
                {!! Form::select('role', ['Admin' => __('general.User_Role_Admin'), 'User' => __('general.User_Role_User')], old('role', $user->role), ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
                @else
                {!! Form::select('role', ['Admin' => __('general.User_Role_Admin'), 'User' => __('general.User_Role_User')], old('role', $user->role), ['class' => 'form-control', 'disabled' => 'true']) !!}
                @endif
                <x-input-error :messages="$errors->get('role_id')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('general.Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('general.Saved') }}</p>
            @endif
        </div>
    </form>
</section>
