<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Flash Message -->
    @if (session('message'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verify.store') }}">
        @csrf

        <div>
            <x-input-label for="two_factor_code" :value="__('Two Factor Code')" />
            <x-text-input id="two_factor_code" class="block mt-1 w-full" type="text" name="two_factor_code" required autofocus />
            <x-input-error :messages="$errors->get('two_factor_code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Verify') }}
            </x-primary-button>
        </div>
    </form>

    <form method="GET" action="{{ route('verify.resend') }}">
        <x-primary-button>
            {{ __('Resend Code') }}
        </x-primary-button>
    </form>
</x-guest-layout>
