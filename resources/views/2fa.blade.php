<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('dashboard') }}">
        @csrf

        <!-- Email Address -->
        <!-- Password -->
        <div class="mt-4">
            <h2>
                We have sent a One-time-Password, please check your email to verify!
            </h2>
            <br>
            
            <x-input-label for="" :value="__('OTP')" />
<div class="flex flex-col items-center justify-center mt-4">
            <x-text-input id="otp" class="block mt-1 w-full" type="text" name="otp" required
                autocomplete="otp" />

            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
                
            <x-primary-button class="m-3 w-full">
                {{ __('Submit') }}
            </x-primary-button>
        </div>
    </div>

       
        
        
    </form>
</x-guest-layout>
