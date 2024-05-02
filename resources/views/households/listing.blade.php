<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Households') }}
        </h1>
    </x-slot>
    {{-- Table & Spacings --}}
    @if(auth()->user()->hasRole('admin', 'bhw'))
    <div class="text-right mr-10">
        <x-primary-button id="create-household-btn">Create Household</x-primary-button>
    </div>
    @endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div>
                        <h1 class="font-bold p-6">List of Households</h1>
                    </div>
                    <div>
                        <div class="text-right p-4">
                            <x-primary-button class="mx-14" id="export-household-btn">Export Households</x-primary-button>
                        </div>
                    </div>
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100 text-center">
                        <tr>
                            <th class="py-2 px-6">Household Name</th>
                            <th class="py-2">Address</th>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($households as $household)
                        <tr class="household-row odd:bg-white even:bg-slate-50 hover:bg-emerald-100 text-center" data-household-id="{{ $household->id }}">
                            <td class="px-6">{{ $household->household_surname }}</td>
                            <td class="p-2">{{ $household->household_address }}</td>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                                <td>
                                    <a href="{{ route('households.edit', $household->id) }}" class="hover:text-gray-500" class="btn btn-primary bg-emerald-500 hover:bg-emerald-700 text-sm text-white font-bold py-2 px-4 rounded-full">
                                        Edit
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