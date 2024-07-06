<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('User\'s Information') }}
        </h1>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    <div class="mb-5 text-right">
        <x-blue-button id="edit-user">Edit User</x-blue-button>
    </div>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="name">Name:</label>
                <x-input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" disabled></x-input>
            </div>

            <div class="form-group m-5">
                <label for="email">Email:</label>
                <x-input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email', $user->email) }}" container="w-80" disabled></x-input>
                @if ($errors->has('email'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('email') }}
                </div>
                @endif
            </div>
        </div>
    </form>

    <script>
        document.getElementById('edit-user').addEventListener('click', function() {
            window.location.href = "{{ route('users.edit', $user->id) }}";
        });
    </script>

</x-app-layout>