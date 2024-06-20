<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
            {{ __('Create Family Profile') }}
        </h1>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('households.store-family') }}">
        @csrf
        <div class="m-5 text-right">
            <x-primary-button type="submit">Create Family</x-primary-button>
        </div>
        <div class="grid grid-cols-2 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="surname">Surname:</label>
                <x-input type="text" id="surname" name="surname" value="{{ old('surname') }}" required></x-input>
                @if ($errors->has('surname'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('surname') }}
                </div>
                @endif
            </div>
            <div class="form-group m-5">
                <label for="total_members">Total Members:</label>
                <x-input type="number" class="form-control" id="total_members" name="total_members" value="{{ old('total_members') }}" required></x-input>
                @if ($errors->has('total_members'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('total_members') }}
                </div>
                @endif
            </div>
        </div>
        <div class="m-5">
            <label for="household_id">Household:</label>
            <select required id="household_id" name="household_id" class="form-select">
                <option value="">Select Household</option>
                @foreach ($households as $household)
                <option  value="{{ $household->id }}" {{ old('household_id') == $household->id ? 'selected' : '' }}>{{ $household->household_surname }}</option>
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