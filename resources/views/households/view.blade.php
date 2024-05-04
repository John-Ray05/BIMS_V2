<x-app-layout>
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight pb-6">
            Household: {{ $household->household_surname }}
        </h1>
    </x-slot>

    <div class="mx-10  bg-white p-5 border rounded-md">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight pb-2">Details</h2>

        <div class="grid grid-cols-2 gap-x-8 gap-y-4 bg-white dark:bg-gray-800 border-2 rounded-md overflow-hidden p-4">
            <div class="flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-gray-200">Household Surname:</h3>
                <p class="text-gray-600 dark:text-gray-400">{{ $household->household_surname }}</p>
            </div>
            <div class="flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-gray-200">Address:</h3>
                <p class="text-gray-600 dark:text-gray-400">{{ $household->household_address }}</p>
            </div>
        </div>

        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight pb-2 mt-8">Families</h2>

        @if(count($household->families) > 0)
        <div class="grid grid-cols-2 gap-x-8 gap-y-4">
            @foreach($household->families as $family)
            <div class="bg-white dark:bg-gray-800 border-2 rounded-md overflow-hidden">
                <a href="{{ route('households.view-family-with-members', ['family' => $family->id]) }}">
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200">{{ $family->surname }} Family</h3>
                        <p class="text-gray-600 dark:text-gray-400">Total Members: {{ $family->familyMembers()->count() }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-600 dark:text-gray-400">No families found for this household.</p>
        @endif
    </div>
    @if(auth()->user()->hasRole('admin','bhw'))
    <div class="text-right m-10">
        <x-primary-button>
            <a href="{{ route('households.create-another-family', ['household' => $household->id]) }}" class="btn btn-primary">Add Family</a>
        </x-primary-button>
    </div>
    @endif
</x-app-layout>