<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Edit Occupation') }}
        </h1>
    </x-slot>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">

                <form method="POST" action="{{ route('occupations.update', $occupation) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2">
                        <div class="m-5">
                            <label for="name">Occupation Name:</label>
                            <x-input type="text" id="name" name="name" value="{{ old('name', $occupation->name) }}" required></x-input>
                        </div>
                    </div>

                    <div class="m-5 text-right">
                        <x-primary-button type="submit">Save</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>