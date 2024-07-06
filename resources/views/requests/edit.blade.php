<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Edit a Request') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button class="mb-2">Back</x-blue-button></a>
            @if ($request->request_status == 'approved')
            <div>
            @if ($request->document_type == 'clearance')
            <x-blue-button class="text-right" type="button" onclick="location.href='{{ route('clearance.view', ['id' => $document_id]) }}'">View Request</x-blue-button>
            @elseif ($request->document_type == 'permit')
            <x-blue-button class="text-right" type="button" onclick="location.href='{{ route('permit.view', ['id' => $document_id]) }}'">View Request</x-blue-button>
            @elseif ($request->document_type == 'certificate')
            <x-blue-button class="text-right" type="button" onclick="location.href='{{ route('certificates.view', ['id' => $document_id]) }}'">View Request</x-blue-button>
            @elseif ($request->document_type == 'cedula')
            <x-blue-button class="text-right" type="button" onclick="location.href='{{ route('cedula.view', ['id' => $document_id]) }}'">View Request</x-blue-button>
            @endif
            </div>
        </div>

        @endif
    </x-slot>

    @include('components.alerts')

    <form action="{{ route('requests.update', ['id' => $request->id]) }}" method="POST" class="grid grid-flow-row gap-3">
        @csrf
        @method('PUT')
        @if ($request->request_status == 'approved' || $request->request_status == 'rejected')
            <div class="grid grid-cols-2 gap-4 bg-white p-5 border rounded-md">
                <div>
                    <label for="requested_by" class="text-sm text-slate-700">Requestor Name:</label>
                    <x-input type="text" id="requested_by" name="requested_by" value="{{ $request->requested_by }}"
                        class="opacity-70" disabled></x-input>
                </div>
                <div class="form-group">
                    <label for="purpose" class="text-sm text-slate-700">Purpose:</label>
                    <x-input type="text" class="form-control opacity-70" id="purpose" name="purpose"
                        value="{{ $request->purpose }}" container="w-80" disabled></x-input>
                </div>
                <div class="form-group">
                    <label for="request_status" class="text-sm text-slate-700">Status:</label>
                    <select name="request_status" id="request_status"
                        class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full"
                        disabled>
                        @if ($request->request_status == 'approved')
                            <option value="new">New</option>
                            <option value="approved" selected>Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'rejected')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected" selected>Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'pending')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending" selected>Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'cancelled')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled" selected>Cancelled</option>
                        @elseif ($request->request_status == 'new')
                            <option value="new" selected>New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="document_type" class="text-sm text-slate-700">Document Type:</label>
                    <select name="document_type" id="document_type"
                        class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        <option value="clearance" {{ $request->document_type == 'clearance' ? 'selected' : '' }}>Clearance</option>
                        <option value="permit" {{ $request->document_type == 'permit' ? 'selected' : '' }}>Permit</option>
                        <option value="certificate" {{ $request->document_type == 'certificate' ? 'selected' : '' }}>Certificate</option>
                        <option value="cedula" {{ $request->document_type == 'cedula' ? 'selected' : '' }}>Cedula</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date_requested" class="text-sm text-slate-700">Date Requested:</label>
                    <x-input type="date" class="form-control opacity-70" id="date_requested" name="date_requested"
                        value="{{ $request->date_requested }}" container="w-80" disabled></x-input>
                </div>
                @if ($request->request_status == 'approved')
                    <div class="form-group">
                        <label for="date_approved" class="text-sm text-slate-700">Date Approved:</label>
                        <x-input type="date" class="form-control opacity-70" id="date_approved" name="date_approved"
                            value="{{ $request->date_approved }}" container="w-80" disabled></x-input>
                    </div>
                    <div class="form-group">
                        <label for="approved_by" class="text-sm text-slate-700">Approved By:</label>
                        <x-input type="text" class="form-control opacity-70" id="approved_by" name="approved_by"
                            value="{{ $request->approved_by }}" container="w-80" disabled></x-input>
                    </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="requested_by" class="text-sm text-slate-700">Requestor Name:</label>
                    <x-input type="text" id="requested_by" name="requested_by"
                        value="{{ old('requested_by', $request->requested_by) }}" required></x-input>
                </div>
                <div class="form-group">
                    <label for="purpose" class="text-sm text-slate-700">Purpose:</label>
                    <x-input type="text" class="form-control" id="purpose" name="purpose"
                        value="{{ old('purpose', $request->purpose) }}" container="w-80" required></x-input>
                </div>
                <div class="form-group">
                    <label for="request_status" class="text-sm text-slate-700">Status:</label>
                    <select name="request_status" id="request_status"
                        class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($request->request_status == 'approved')
                            <option value="new">New</option>
                            <option value="approved" selected>Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'rejected')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected" selected>Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'pending')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending" selected>Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @elseif ($request->request_status == 'cancelled')
                            <option value="new">New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled" selected>Cancelled</option>
                        @elseif ($request->request_status == 'new')
                            <option value="new" selected>New</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="document_type" class="text-sm text-slate-700">Document Type:</label>
                    <select name="document_type" id="document_type"
                        class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($request->document_type == 'clearance')
                            <option value="clearance" selected>Clearance</option>
                            <option value="permit">Permit</option>
                            <option value="certificate">Certificate</option>
                            <option value="cedula">Cedula</option>
                        @elseif ($request->document_type == 'permit')
                            <option value="clearance">Clearance</option>
                            <option value="permit" selected>Permit</option>
                            <option value="certificate">Certificate</option>
                            <option value="cedula">Cedula</option>
                        @elseif ($request->document_type == 'certificate')
                            <option value="clearance">Clearance</option>
                            <option value="permit">Permit</option>
                            <option value="certificate" selected>Certificate</option>
                            <option value="cedula">Cedula</option>
                        @elseif ($request->document_type == 'cedula')
                            <option value="clearance">Clearance</option>
                            <option value="permit">Permit</option>
                            <option value="certificate">Certificate</option>
                            <option value="cedula" selected>Cedula</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="date_approved" class="text-sm text-slate-700">Date Approved:</label>
                    <x-input type="date" class="form-control" id="date_approved" name="date_approved"
                        value="{{ old('date_approved', $request->date_approved) }}" container="w-80">
                    </x-input>
                </div>
                <div class="form-group">
                    <label for="approved_by" class="text-sm text-slate-700">Approved By:</label>
                    <x-input type="text" class="form-control" id="approved_by" name="approved_by"
                        value="{{ old('approved_by', $request->approved_by) }}" container="w-80"></x-input>
                </div>
            </div>
            <div class="text-right">
                <x-blue-button type="submit">Update Request</x-blue-button>
            </div>
        @endif
    </form>
</x-app-layout>
