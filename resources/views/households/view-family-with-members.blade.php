<x-app-layout>
    <div class="mr-11 text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
        <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
    </div>
    <div class="mx-10  bg-white p-5 border rounded-md">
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
                            <tr class="household-row odd:bg-white even:bg-slate-50 hover:bg-red-100 text-center">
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
            
                <a href="{{ route('households.create-family-member', ['family' => $family->id]) }}">
                    <x-blue-button>
                        Add Family Member
                    </x-blue-button>
                </a>
            
        </div>
    </div>
</x-app-layout>