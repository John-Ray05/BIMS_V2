<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Requests') }}
        </h2>
        @if(auth()->user()->hasRole('admin'))
        <div <div class="text-right">
            <x-blue-button onclick="window.location='{{ route('requests.create') }}'">Create a Request </x-blue-button>
        </div>
        @endif
    </x-slot> 

    @include('components.alerts')

    {{-- Table & Spacings --}}
    <div>
        <div class="max-w-7xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg" style="overflow-x: auto;">
                <div>
                    <h1 class="font-bold p-6">List of Requests</h1>
                </div>
                @auth
                <table class="w-full py-3 table-auto" id="myTable">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="columns-auto py-4 px-4 text-left">Requestor</th>
                            <th class="columns-auto py-4 px-4 text-left">Purpose</th>
                            <th class="py-2 text-left">Status</th>
                            <th class="py-2 text-left">Date Requested</th>
                            <th class="py-2 text-left">Document Type</th>
                            <th class="py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-red-100 request-row" data-request-id="{{ $request->id }}">
                            <td class="px-6">{{ $request->requested_by }}</td>
                            <td>{{ $request->purpose }}</td>
                            <td class="py-2">
                                {{-- <form method="POST" action="{{ route('requests.update', ['id' => $request->id]) }}" id="form">
                                    @csrf
                                    @method('PUT') 
                                    <select onchange="showModal()" class="ring-0 ring-transparent border-0 w-fit focus:border-0" id="request_status" name="request_status" data-original-value="{{ $request->request_status }}">
                                        @if ($request->request_status == 'new')
                                        <option value="new" selected>New</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="rejected">Rejected</option>
                                        @elseif ($request->request_status == 'pending')
                                        <option value="new">New</option>
                                        <option value="pending" selected>Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="rejected">Rejected</option>
                                        @elseif ($request->request_status == 'approved')
                                        <option value="new">New</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved" selected>Approved</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="rejected">Rejected</option>
                                        @elseif ($request->request_status == 'cancelled')
                                        <option value="new">New</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="cancelled" selected>Cancelled</option>
                                        <option value="rejected">Rejected</option>
                                        @elseif ($request->request_status == 'rejected')
                                        <option value="new">New</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="rejected" selected>Rejected</option>
                                        @endif
                                    </select>
                                    <div id="modal-container" class="modal hidden">
                                        <div class="fixed left-0 top-0 z-[1055] h-full w-full overflow-y-auto overflow-x-hidden outline-none bg-slate-300/50 flex flex-col justify-center place-content-center align-middle items-center">
                                            <div class="bg-white rounded-lg shadow-lg p-4 max-w-md h-fit w-96">
                                                <h2 class="text-lg font-bold mb-4">Save Changes?</h2>
                                                <p class="mb-4">Are you sure you want to save changes?</p>
                                                <div class="flex justify-end mt-2">
                                                    <button id="cancel-btn" class="bg-gray-400 hover:bg-gray-600 text-white font-bold py-2 px-5 rounded mr-2" type="button" onclick="discardChanges()">Cancel</button>
                                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-7 rounded" id="save-btn" onclick="saveChanges()">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form> --}}
                                <p class="capitalize">{{ $request->request_status }}</p>
                            </td>
                            <td class="py-2">{{ $request->date_requested }}</td>
                            <td class="py-2">
                                @if ($request->document_type == 'clearance')
                                <span class="py-1 px-2 rounded-xl bg-blue-100 text-blue-800">
                                    Clearance
                                </span>
                                @elseif ($request->document_type == 'permit')
                                <span class="py-1 px-2 rounded-xl bg-purple-100 text-purple-800">
                                    Permit
                                </span>
                                @elseif ($request->document_type == 'certificate')
                                <span class="py-1 px-2 rounded-xl bg-red-100 text-red-900">
                                    Certificate
                                </span>
                                @elseif ($request->document_type == 'cedula')
                                <span class="py-1 px-2 rounded-xl bg-red-100 text-green-900">
                                    Cedula
                                </span>
                                @endif
                            </td>
                            <td class="py-2">
                                @if ($request->request_status == 'approved' || $request->request_status == 'rejected')
                                <x-secondary-button><a href="{{ route('requests.edit', ['id' => $request->id]) }}">Open</a></x-secondary-button>
                                @else
                                <x-secondary-button><a href="{{ route('requests.edit', ['id' => $request->id]) }}">Edit</a></x-secondary-button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endauth
            </div>
        </div>
    </div>
    <!-- Include the jQuery library -->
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
        // Get the modal
        var modal = document.getElementById("modal-container");

        // Get the select element
        var select = document.getElementById("request_status");

        function showModal() {
            // Get the modal element by ID
            var modal = document.getElementById('modal-container');

            // Display the modal
            modal.style.display = 'block';
        }

        function discardChanges() {
            // Reset the form to its original values
            $('form').trigger('reset');

            // Get the modal element by ID
            var modal = document.getElementById('modal-container');

            // Hide the modal
            modal.style.display = 'none';
        }

        function saveChanges() {
            // Submit the form to update the request status
            $('form').submit();
        }
    </script>
</x-app-layout>