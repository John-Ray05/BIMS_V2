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
        <div class="bg-white p-4 rounded-lg max-w-lg mx-auto overflow-auto" style="height: 700px;">
            <h2 class="text-xl font-bold mb-4 text-center">
                Terms and Conditions for Barangay Information Management System with Geomapping</h2>

                <p>Welcome to the Barangay Information Management System with Geomapping ("the System"). These terms and conditions govern your use of the System. By7 accessing or using the System, you agree to be bound by these terms and conditions.</p>
                <br>
                <p>1. Access and Use:</p>
                    <p>   - You must be a registered user to access the System. Registration requires providing accurate and complete information.</p>
                    <p>   - You agree to use the System only for lawful purposes and in accordance with these terms and conditions.</p>
                    <br>
                <p>2. Intellectual Property:</p>
                    <p>   - The System and its original content, features, and functionality are owned by Barangay Bodega Floridablanca Pampanga and are protected by international copyright, trademark, patent, trade secret, and other intellectual property or proprietary rights laws.</p>
                    <br>
                <p>3. Data Privacy:
                    <p>   - Your use of the System may involve the collection and processing of personal data. Our Privacy Policy governs how we collect, use, and disclose personal information. By using the System, you consent to the practices described in the Privacy Policy.</p>
                    <br>
                    <p>4. User Responsibilities:</p>
                    <p> - You are responsible for maintaining the confidentiality of your account and password.</p>
                    <p> - You agree to notify us immediately of any unauthorized access to or use of your account.</p>
                    <br>
                   <p>5. Prohibited Activities:</p>
                   <p>  - You agree not to engage in any activity that:</p>
                   <p>  - Violates any applicable laws or regulations.</p>
                   <p>  - Infringes upon the rights of others.</p>
                   <p>  - Interferes with or disrupts the System or servers.</p>
                   <p>  - Attempts to gain unauthorized access to the System.</p>
                   <br>
                   <p>6. Limitation of Liability:</p>
                   <p>  - In no event shall Barangay Bodega Floridablanca Pamapanga be liable for any indirect, incidental, special, consequential, or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, arising out of or in connection with your use of the System.</p>
                   <br>
                   <p>7. Modifications to Terms:</p>
                   <p>  - We reserve the right to modify or replace these terms and conditions at any time. Changes will be effective immediately upon posting on the System.</p>
                   <p>  - Continued use of the System after any such changes constitutes your consent to such changes.</p>
                   <br>
                   <p>8. Termination:</p>
                   <p>  - We may terminate or suspend your access to the System immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach these terms and conditions.</p>
                   <br>
                   <p>9. Governing Law: </p>
                   <p>  - These terms and conditions shall be governed by and construed in accordance with the laws of [Your Country/State], without regard to its conflict of law provisions.</p>
                   <br>
                   <p>10. Contact Us:</p>
                   <p>  - If you have any questions about these terms and conditions, please contact us at brgy.bodega@gmail.com</p>
                   <br>
                   <p>By using the Barangay Information Management System with Geomapping, you acknowledge that you have read, understood, and agree to be bound by these terms and conditions.</p>
            <button class="mt-4 bg-red-600 text-white px-4 py-2 rounded" onclick="closeModal('termsModal')">Close</button>
        </div>
    </div>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="hidden fixed inset-0 z-50 overflow-auto bg-black bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-4 rounded-lg max-w-lg mx-auto overflow-auto" style="height: 700px;">
            <h2 class="text-xl font-bold mb-4 text-center">Barangay Information Management System with Geomapping - Privacy Policy</h2>
            

            <p>This Privacy Policy describes how the Barangay Information Management System with Geomapping (hereinafter referred to as the "System") collects, uses, and discloses your personal information.</p>
            <br>  
            <p>Information We Collect</p>
            <br>   
            <p>The System may collect the following types of personal information:</p>
                
            <p>  * Personal Information Provided by You: This may include your name, contact information (e.g., email address, phone number), address, and other information you provide when registering for or using the System.</p>
            <p>  * Geolocation Data: The System may collect your geolocation data, such as your GPS coordinates, to provide certain features or services. You can control your geolocation data settings on your device.</p>
            <br>  
            <p>Use of Information</p>
                
            <p>We may use the information we collect for the following purposes:</p>
                
            <p>  * To provide, operate, and maintain the System</p>
            <p>  * To process and respond to your inquiries and requests</p>
            <p>  * To send you important information about the System, including updates, security alerts, and support messages</p>
            <p>  * To improve the System and develop new features and services</p>
            <p>  * To comply with legal and regulatory requirements</p>
            <br>  
            <p>Disclosure of Information</p>
                
            <p>We may disclose your information to third-party service providers who help us operate the System and provide related services. These service providers are obligated to protect your information and use it only for the purposes we have specified.</p>
                
            <p>We may also disclose your information if required by law or to protect the rights, property, or safety of ourselves or others.</p>
            <br>   
            <p>Data Security</p>
                
            <p>We take reasonable steps to protect your information from unauthorized access, disclosure, alteration, or destruction. However, no internet transmission or electronic storage method is completely secure. Therefore, we cannot guarantee the absolute security of your information.</p>
            <br>   
            <p>Your Choices</p>
                
            <p>You can choose to:</p>
                
            <p>  * Access and update your personal information through the System</p>
            <p>  * Opt out of receiving marketing communications from us</p>
            <br>
                
            <p>Changes to this Privacy Policy</p>
                
            <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on the System.</p>
            <br>  
            <p>Contact Us</p>
                
            <p>If you have any questions about this Privacy Policy, please contact us at brgy.bodega@gmail.com</p>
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
