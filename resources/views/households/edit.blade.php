<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-2xl sm:text-3xl md:text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
            {{ __('Edit Household Profile') }}
        </h1>
        <div class="text-right pt-6 sm:pt-10 md:pt-20 pb-2">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('households.update', $household->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-5 text-right">
            <x-blue-button type="submit">Update Household</x-blue-button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 bg-white p-5 border rounded-md gap-5">
            <div class="m-5">
                <label for="household_surname">Household Surname:</label>
                <x-input type="text" id="household_surname" name="household_surname" value="{{ old('household_surname', $household->household_surname) }}" required></x-input>
                @if ($errors->has('household_surname'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('household_surname') }}
                </div>
                @endif
            </div>
            <div class="form-group m-5">
                <label for="household_address">Address:</label>
                <x-input type="text" class="form-control" id="household_address" name="household_address" value="{{ old('household_address', $household->household_address) }}" required></x-input>
            </div>
        </div>
    </form>
    @endauth
</x-app-layout>
