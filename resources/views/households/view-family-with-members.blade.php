<x-app-layout>
    <div class="container">
        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight">{{ $family->surname }} Family Members</h1>
        @if (count($familyMembers) > 0)

        <div class="py-12">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="w-full py-3 table-fixed">
                        <thead class="bg-slate-100 text-center">
                            <tr>
                                <th class="py-2 px-6">Name</th>
                                <th class="py-2">Position</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($familyMembers as $familyMember)
                            <tr class="household-row odd:bg-white even:bg-slate-50 hover:bg-emerald-100 text-center">
                                <td class="px-6">{{ $familyMember->name }}</td>
                                <td class="p-2">{{ $familyMember->position }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <p class="my-10">No family members found.</p>
        @endif

        <div class="text-right mx-12">
            <x-primary-button>
                <a href="{{ route('households.create-family-member', ['family' => $family->id]) }}">Add Family Member</a>
            </x-primary-button>
        </div>
    </div>
</x-app-layout>