<x-app-layout>
    <div class="text-right pt-6 sm:pt-10 md:pt-20 pb-2 mr-4 sm:mr-6 md:mr-10">
        <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
    </div>
    <div class="mx-4 sm:mx-6 md:mx-10 bg-white dark:bg-gray-800 p-5 border rounded-md">
        <div class="max-w-2xl mx-auto">
            <div class="card">
                <x-slot name="header">
                    <h1 class="font-bold text-2xl sm:text-3xl md:text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
                        {{ __('Add Another Family') }}
                    </h1>
                </x-slot>
                <div class="card-body">
                    <form method="POST" action="{{ route('households.store-family') }}">
                        @csrf
                        <input type="hidden" name="household_id" value="{{ $household->id }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white dark:bg-gray-800 p-5 border rounded-md">
                            <div class="m-3">
                                <label for="surname" class="text-sm text-slate-700 dark:text-gray-200">{{ __('Surname') }}</label>
                                <x-input id="surname" type="text" class="w-full p-3 text-sm leading-5 text-black dark:text-gray-200 border-2 rounded-md border-slate-400 bg-white dark:bg-gray-800 focus:ring-blue-500 focus:border-blue-500 @error('surname') is-invalid @enderror" name="surname" value="{{ old('surname') }}" required autocomplete="surname" autofocus></x-input>
                                @error('surname')
                                <span class="invalid-feedback text-red-500" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="m-3">
                                <label for="total_members" class="text-sm text-slate-700 dark:text-gray-200">{{ __('Total Members') }}</label>
                                <x-input id="total_members" type="number" class="w-full p-3 text-sm leading-5 text-black dark:text-gray-200 border-2 rounded-md border-slate-400 bg-white dark:bg-gray-800 focus:ring-blue-500 focus:border-blue-500 @error('total_members') is-invalid @enderror" name="total_members" value="{{ old('total_members') }}" required autocomplete="total_members"></x-input>
                                @error('total_members')
                                <span class="invalid-feedback text-red-500" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="m-3 text-right">
                            <x-blue-button type="submit" class="btn btn-primary">
                                {{ __('Save') }}
                            </x-blue-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
