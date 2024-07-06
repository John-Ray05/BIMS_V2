<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-4xl text-gray-800 leading-tight">
            {{ __('Create Occupation') }}
        </h2>
        <div class="mx-14 text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('occupations.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="name" :value="__('Occupation Name')"></label>
                            <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            @if ($errors->has('name'))
                            <div class="invalid-feedback text-blue-500">
                                {{ $errors->first('name') }}
                            </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-blue-button class="ml-4">
                                {{ __('Create Occupation') }}
                            </x-blue-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>