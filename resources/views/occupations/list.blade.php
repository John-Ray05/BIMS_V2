<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('List of Occupations') }}
        </h1>

        {{-- Table & Spacings --}}
    </x-slot>

    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div>
                    <h1 class="font-bold p-6">List of Occupations</h1>
                </div>
                @if(auth()->user()->hasRole('admin', 'bhw'))
                <div class="text-right">
                    <x-blue-button class="mx-5" id="create-occupation-btn">Add Occupation</x-blue-button>
                </div>
                @endif
                <div id="tbl-main" style="overflow-x: auto;">
                    <table class="w-full py-1 table-fixed" id="myTable">
                        <thead class="bg-slate-100 text-center">
                            <tr>
                                <th class="py-2 px-6">Occupation</th>
                                @if(auth()->user()->hasRole('admin'))
                                    <th></th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($occupations as $occupation)
                            <tr class="occupation-row odd:bg-white even:bg-slate-50 hover:bg-blue-100 text-center" data-occupation-id="{{ $occupation->id }}">
                                <td class="px-6">{{ $occupation->name }}</td>
                                @if(auth()->user()->hasRole('admin'))
                                    <td>
                                        <a href="{{ route('occupations.edit', $occupation->id) }}">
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

        const occupationRows = document.querySelectorAll('.occupation-row');

        occupationRows.forEach((row) => {
            const occupationId = row.getAttribute('data-occupation-id');

            row.addEventListener('click', () => {
                window.location.href = `/occupations/${occupationId}/view`;
            });
        });

        document.getElementById('create-occupation-btn').addEventListener('click', function() {
            window.location.href = "{{ route('occupations.create') }}";
        });
    </script>
</x-app-layout>