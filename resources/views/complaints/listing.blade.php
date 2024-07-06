<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Complaints') }}
        </h2>
        <div class="text-right p-4">
            <button class="bg-white hover:bg-gray-200 text-sm font-bold mx-9 py-2 px-4 rounded text-center">Export Complaints</button>
        </div>
        </x-slot>

    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div>
                        <h1 class="font-bold p-6">List of Complaints</h1>
                    </div>
                    @if(auth()->user()->hasRole('admin'))
                    <div class="text-right">
                        <x-blue-button class="m-14 my-5" id="create-complaint-button">Add New Complaint</x-blue-button>
                    </div>
                    @endif
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100 text-center">
                        <tr>
                            <th class="py-2 px-6">Title</th>
                            <th class="py-2">Complainant</th>
                            <th class="py-2">Assailant</th>
                            <th class="py-2">Location</th>
                            @if(auth()->user()->hasRole('admin'))
                                <th class="py-2">Action</th>
                                <th class="py-2"> </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint)
                        <tr class="complaint-row odd:bg-white even:bg-slate-50 hover:bg-blue-100 text-center" data-complaint-id="{{ $complaint->id }}">
                            <td class="px-6">{{ $complaint->title }}</td>
                            <td class="p-2">{{ $complaint->complainant }}</td>
                            <td class="p-2">{{ $complaint->assailant }}</td>
                            <td class="p-2">{{ $complaint->incident_location }}</td>
                            @if(auth()->user()->hasRole('admin'))
                                <td>
                                    <a href="{{ route('complaints.edit', $complaint->id) }}">
                                    <x-secondary-button>
                                        Edit
                                    </x-secondary-button>
                                    </a>
                                </td>
                                <td>
                                    <x-blue-button>
                                        view
                                    </x-blue-button>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endauth
                <div class="mx-6 my-3">
                    {{ $complaints->links() }}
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

        const complaintRows = document.querySelectorAll('.complaint-row');

        complaintRows.forEach((row) => {
            const complaintId = row.getAttribute('data-complaint-id');

            row.addEventListener('click', () => {
                window.location.href = `/complaints/${complaintId}/view`;
            });
        });

        document.getElementById('create-complaint-button').addEventListener('click', function() {
            window.location.href = "{{ route('complaints.create') }}";
        });

        document.getElementById('export-complaints-btn').addEventListener('click', function() {
            window.location.href = "{{ route('complaints.export') }}";
        });
    </script>
</x-app-layout>