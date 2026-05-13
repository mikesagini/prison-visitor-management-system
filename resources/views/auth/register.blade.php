<x-guest-layout>

    <h2 class="text-xl font-semibold mb-4 text-center">
        Visitor Registration
    </h2>

    <form method="POST" action="{{ route('visitor.register') }}" enctype="multipart/form-data">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- National ID -->
        <div class="mt-4">
            <x-input-label for="national_id" :value="__('National ID')" />
            <x-text-input id="national_id" class="block mt-1 w-full" type="text" name="national_id" :value="old('national_id')" required />
            <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
        </div>

        <!-- Phone Number -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Profile Photo -->
        <div class="mt-4">
            <x-input-label for="profile_photo" :value="__('Profile Photo')" />
            <input id="profile_photo" class="block mt-1 w-full" type="file" name="profile_photo" accept="image/jpeg,image/png" required>
            <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
        </div>

        <!-- ID Scan -->
        <div class="mt-4">
            <x-input-label for="id_scan" :value="__('ID Scan')" />
            <input id="id_scan" class="block mt-1 w-full" type="file" name="id_scan" accept="image/jpeg,image/png,application/pdf" required>
            <x-input-error :messages="$errors->get('id_scan')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('visitor.login') }}">
                {{ __('Already registered? Login') }}
            </a>
            <x-primary-button>{{ __('Register') }}</x-primary-button>
        </div>
    </form>

</x-guest-layout>