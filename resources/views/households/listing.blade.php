<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Households') }}
        </h1>
        {{-- Table & Spacings --}}
        <div>
            <div class="text-right">
                <button class="bg-white hover:bg-gray-200 text-sm font-bold mx-9 py-2 px-4 rounded text-center" id="export-household-btn">Export Households</button>
            </div>
        </div>
    </x-slot>
    
    

    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div>
                        <h1 class="font-bold p-6">List of Households</h1>
                    </div>
                    @if(auth()->user()->hasRole('admin', 'bhw'))
                    <div class="text-right my-5 mr-10">
                        <x-blue-button id="create-household-btn">Create Household</x-blue-button>
                    </div>
                    @endif
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-2 px-6 text-center">Household Name</th>
                            <th class="py-2 text-center">Address</th>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                                <th class="py-2 text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($households as $household)
                        <tr class="household-row odd:bg-white even:bg-slate-50 hover:bg-blue-100 text-center" data-household-id="{{ $household->id }}">
                            <td class="px-6">{{ $household->household_surname }}</td>
                            <td class="p-2">{{ $household->household_address }}</td>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                                <td>
                                    <a href="{{ route('households.edit', $household->id) }}" class="hover:text-gray-500" class="btn btn-primary bg-blue-500 hover:bg-blue-700 text-sm text-white font-bold py-2 px-4 rounded-full">
                                        <x-secondary-button>
                                        Edit
                                        </x-secondary-button>
                                    </a>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endauth
                <div class="mx-6 my-3">
                    {{ $households->links() }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#myTable').DataTable({
                "lengthMenu": [10, 25, 50, 75, 100],
                "pageLength": 25,
                "columnDefs": [{
                    "orderable": false,
                    "targets": -1
                }]
            });
        });

        const householdRows = document.querySelectorAll('.household-row');

        householdRows.forEach((row) => {
            const householdId = row.getAttribute('data-household-id');

            row.addEventListener('click', () => {
                window.location.href = `/households/${householdId}/view`;
            });
        });

        document.getElementById('create-household-btn').addEventListener('click', function() {
            window.location.href = "{{ route('households.create') }}";
        });

        document.getElementById('export-household-btn').addEventListener('click', function() {
            window.location.href = "{{ route('households.export') }}";
        });
    </script>
</x-app-layout>