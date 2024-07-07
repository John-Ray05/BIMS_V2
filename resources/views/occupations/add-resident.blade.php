<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <h2 class="font-semibold text-2xl sm:text-4xl text-gray-800 leading-tight">
                Add Resident to {{ $occupation->name }}
            </h2>
            <div class="text-right mt-4 sm:mt-0">
                <a onclick="history.back()">
                    <x-blue-button>Back</x-blue-button>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('occupations.store-resident', $occupation->id) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-lg font-bold mb-2" for="resident_id">
                            Select Resident:
                        </label>
                        <select class="form-select w-full" id="resident_id" name="resident_id">
                            @foreach($residents as $resident)
                            <option value="{{ $resident->id }}">{{ $resident->getFullName() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-end">
                        <x-blue-button class="btn-primary" type="submit">
                            Add Resident
                        </x-blue-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
