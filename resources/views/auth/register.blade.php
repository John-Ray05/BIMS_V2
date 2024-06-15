<x-guest-layout class="justify-center my-10">
    <form id="registerForm" method="POST" action="{{ route('register') }}" class="justify-center my-10">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p id="passwordHelpBlock" class="text-sm text-gray-600 mt-2">
                Your password must be at least 8 characters long, contain uppercase and lowercase letters, numbers, and special characters.
            </p>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Terms of Use and Privacy Policy -->
        <div class="mt-4">
            <input type="checkbox" id="terms" name="terms" required class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500">
            <label for="terms">
                {!! __(' I agree to the :terms_of_use and :privacy_policy', [
                    'terms_of_use' => '<a href="#!" data-modal-target="termsModal" class="text-red-600 underline">Terms of Use</a>',
                    'privacy_policy' => '<a href="#!" data-modal-target="privacyModal" class="text-red-600 underline">Privacy Policy</a>',
                ]) !!}
            </label>
            <x-input-error :messages="$errors->get('terms')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-primary-button class="w-full">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-center mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }} <text class="underline text-sm text-red-600 hover:text-gray-900" href="{{ route('login') }}">Login</text>
            </a>
        </div>
    </form>

    <!-- Terms of Use Modal -->
    <div id="termsModal" class="hidden fixed inset-0 z-50 overflow-auto bg-black bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-4 rounded-lg max-w-lg mx-auto">
            <h2 class="text-xl font-bold mb-4">Terms of Use</h2>
            <p><!-- Terms of Use content goes here --></p>
            <button class="mt-4 bg-red-600 text-white px-4 py-2 rounded" onclick="closeModal('termsModal')">Close</button>
        </div>
    </div>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="hidden fixed inset-0 z-50 overflow-auto bg-black bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-4 rounded-lg max-w-lg mx-auto">
            <h2 class="text-xl font-bold mb-4">Privacy Policy</h2>
            <p><!-- Privacy Policy content goes here --></p>
            <button class="mt-4 bg-red-600 text-white px-4 py-2 rounded" onclick="closeModal('privacyModal')">Close</button>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-modal-target]').forEach(function (element) {
                element.addEventListener('click', function () {
                    const target = this.getAttribute('data-modal-target');
                    document.getElementById(target).classList.remove('hidden');
                });
            });
        });

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Password validation
        document.getElementById('registerForm').addEventListener('submit', function (event) {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const passwordCriteria = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

            if (!passwordCriteria.test(password)) {
                event.preventDefault();
                alert('Password does not meet the criteria. It must be at least 8 characters long, contain uppercase and lowercase letters, numbers, and special characters.');
            } else if (password !== passwordConfirmation) {
                event.preventDefault();
                alert('Password and Confirm Password do not match.');
            }
        });
    </script>

    <!-- Tailwind CSS for responsive design -->
    <style>
        @import url('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');
    </style>
</x-guest-layout>
