<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="Username" :value="__('Username')" />
            <x-text-input id="Username" class="block mt-1 w-full" type="text" name="Username" :value="old('Username')" required autofocus />
            <x-input-error :messages="$errors->get('Username')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="NamaLengkap" :value="__('Nama Lengkap')" />
            <x-text-input id="NamaLengkap" class="block mt-1 w-full" type="text" name="NamaLengkap" :value="old('NamaLengkap')" required />
            <x-input-error :messages="$errors->get('NamaLengkap')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="Alamat" :value="__('Alamat')" />
            <textarea id="Alamat" name="Alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('Alamat') }}</textarea>
            <x-input-error :messages="$errors->get('Alamat')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="Email" :value="__('Email')" />
            <x-text-input id="Email" class="block mt-1 w-full" type="email" name="Email" :value="old('Email')" required />
            <x-input-error :messages="$errors->get('Email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="Password" :value="__('Password')" />
            <x-text-input id="Password" class="block mt-1 w-full" type="password" name="Password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('Password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="Password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="Password_confirmation" class="block mt-1 w-full" type="password" name="Password_confirmation" required />
            <x-input-error :messages="$errors->get('Password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>