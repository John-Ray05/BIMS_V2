<x-app-layout>
    <div class="mr-11 text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
        <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
    </div>
    <div class="mx-10  bg-white p-5 border rounded-md">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <x-slot name="header">
                        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
                            {{ __('Add Another Family') }}
                        </h1>
                    </x-slot>
                    <div class="card-body">
                        <form method="POST" action="{{ route('households.store-family') }}">
                            @csrf
                            <x-input type="hidden" name="household_id" value="{{ $household->id }}"></x-input>
                            <div class="grid grid-cols-2 bg-white p-5 border rounded-md">
                                <div class="form-group row">
                                    <label for="surname" class="col-md-4 col-form-label text-md-right">{{ __('Surname') }}</label>

                                    <div class="col-md-6 m-3">
                                        <x-input id="surname" type="text" class="form-control @error('surname') is-invalid @enderror" name="surname" value="{{ old('surname') }}" required autocomplete="surname" autofocus></x-input>

                                        @error('surname')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="total_members" class="col-md-4 col-form-label text-md-right">{{ __('Total Members') }}</label>

                                    <div class="col-md-6 m-3">
                                        <x-input id="total_members" type="number" class="form-control @error('total_members') is-invalid @enderror" name="total_members" value="{{ old('total_members') }}" required autocomplete="total_members"></x-input>

                                        @error('total_members')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row m-3 text-right">
                                <div class="col-md-6 offset-md-4">
                                    <x-blue-button type="submit" class="btn btn-primary">
                                        {{ __('Save') }}
                                    </x-blue-button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>