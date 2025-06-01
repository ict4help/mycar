<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        @include('partials.stylesheets')
        
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('general.Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- State -->
        <div class="mt-4">
            <x-input-label for="userstate" :value="__('general.User_State')" />
            <!-- <x-text-input id="userstate" class="block mt-1 w-full" type="text" name="userstate" :value="old('userstate')" required autofocus autocomplete="userstate" /> -->
            {!! Form::select('userstate', ['NC' => __('general.User_State_NC'), 'C' => __('general.User_State_C')], null, ['class' => 'form-control', 'placeholder' => __('general.Selection')]) !!}
            <x-input-error :messages="$errors->get('userstate')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('general.Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('general.Confirm_Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <p class="d-inline-flex mt-2">
          <button class="btn btn-sm btn-outline-dark text-center" type="button" style="width: 10rem;" data-bs-toggle="collapse" data-bs-target="#collapseHolidaysCreate" aria-expanded="false" aria-controls="collapseHolidaysCreate">
            <img src="{{ route('getIcon', 'importance-20.png') }}" class="start-0 px-2"></img>{{ __('general.Good_To_Know') }}
          </button>
        </p>
        <div class="collapse" id="collapseHolidaysCreate">
          <div class="card card-body">
            {{ __('general.Good_To_Know_Text') }}
          </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('general.Already_Registered') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('general.Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
