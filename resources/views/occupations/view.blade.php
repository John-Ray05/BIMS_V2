<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-4xl text-gray-800 leading-tight">
            {{ $occupation->name }}
        </h2>
        <div class="mr-16 text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    

    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="text-right">
                    <x-blue-button class="m-5" id="add-resident-btn">Add Resident</x-blue-button>
                </div>
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-2">Residents</h3>
                    <table class="table-fixed w-full">
                        <thead>
                            <tr>
                                <th class="w-1/2 px-4 py-2">Full Name</th>
                                <th class="w-1/2 px-4 py-2">Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($occupation->residents as $resident)
                            <tr>
                                <td class="border px-4 py-2">{{ $resident->getFullName() }}</td>
                                <td class="border px-4 py-2">{{ $resident->address }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const occupationRows = document.querySelectorAll('.occupation-row');
        const addResidentBtn = document.getElementById('add-resident-btn');

        occupationRows.forEach((row) => {
            const occupationId = row.getAttribute('data-occupation-id');

            row.addEventListener('click', () => {
                window.location.href = `/occupations/${occupationId}/view`;
            });
        });

        addResidentBtn.addEventListener('click', function() {
            window.location.href = "{{ route('occupations.add-resident', ['occupation' => $occupation->id]) }}";
        });

        document.getElementById('create-occupation-btn').addEventListener('click', function() {
            window.location.href = "{{ route('occupations.create') }}";
        });
    </script>
</x-app-layout>