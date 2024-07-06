<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Create User\'s Profile') }}
        </h1>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="grid grid-cols-2 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="name">Name:</label>
                <x-input type="text" id="name" name="name" value="{{ old('name') }}" required></x-input>
            </div>

            <div class="form-group m-5">
                <label for="email">Email:</label>
                <x-input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required></x-input>
                @if ($errors->has('email'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('email') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="password">Password:</label>
                <x-input type="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" id="password" name="password" required></x-input>
                @if ($errors->has('password'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('password') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="password_confirmation">Confirm Password:</label>
                <x-input type="password" class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}" id="password_confirmation" name="password_confirmation" required></x-input>
                @if ($errors->has('password_confirmation'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('password_confirmation') }}
                </div>
                @endif
            </div>
        </div>

        <div class="m-5 text-right">
            <x-blue-button type="submit">Create User</x-blue-button>
        </div>

    </form>
    @endauth
</x-app-layout>