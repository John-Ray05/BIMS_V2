<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-2xl sm:text-3xl md:text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
            {{ __('Create Family Profile') }}
        </h1>
        <div class="text-right pt-6 sm:pt-10 md:pt-20 pb-2">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('households.store-family') }}" class="mx-4 sm:mx-6 md:mx-10 bg-white dark:bg-gray-800 p-5 border rounded-md">
        @csrf
        <div class="mb-5 text-right">
            <x-blue-button type="submit">Create Family</x-blue-button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white dark:bg-gray-800 p-5 border rounded-md">
            <div class="m-5">
                <label for="surname" class="text-sm text-slate-700 dark:text-gray-200">Surname:</label>
                <x-input type="text" id="surname" name="surname" value="{{ old('surname') }}" required class="w-full p-3 text-sm leading-5 text-black dark:text-gray-200 border-2 rounded-md border-slate-400 bg-white dark:bg-gray-800 focus:ring-blue-500 focus:border-blue-500"></x-input>
                @if ($errors->has('surname'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('surname') }}
                </div>
                @endif
            </div>
            <div class="form-group m-5">
                <label for="total_members" class="text-sm text-slate-700 dark:text-gray-200">Total Members:</label>
                <x-input type="number" id="total_members" name="total_members" value="{{ old('total_members') }}" required class="w-full p-3 text-sm leading-5 text-black dark:text-gray-200 border-2 rounded-md border-slate-400 bg-white dark:bg-gray-800 focus:ring-blue-500 focus:border-blue-500"></x-input>
                @if ($errors->has('total_members'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('total_members') }}
                </div>
                @endif
            </div>
        </div>
        <div class="m-5">
            <label for="household_id" class="text-sm text-slate-700 dark:text-gray-200">Household:</label>
            <select required id="household_id" name="household_id" class="form-select w-full p-3 text-sm leading-5 text-black dark:text-gray-200 border-2 rounded-md border-slate-400 bg-white dark:bg-gray-800 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Select Household</option>
                @foreach ($households as $household)
                <option value="{{ $household->id }}" {{ old('household_id') == $household->id ? 'selected' : '' }}>{{ $household->household_surname }}</option>
                @endforeach
            </select>
            @if ($errors->has('household_id'))
            <div class="invalid-feedback text-red-500">
                {{ $errors->first('household_id') }}
            </div>
            @endif
        </div>
    </form>
    @endauth
</x-app-layout>
