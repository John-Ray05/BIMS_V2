<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Users') }}
        </h1>

        {{-- Table & Spacings --}}
    <div class="text-right mr-10">
        <x-blue-button id="create-user-btn">Create User</x-blue-button>
    </div>
    </x-slot>
    
    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div>
                    <h1 class="font-bold p-6">List of Users</h1>
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100 text-center">
                        <tr>
                            <th class="py-2 px-6">Name</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Role:</th>
                            <!-- <th class="py-2">Created At</th> -->
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr class="user-row odd:bg-white even:bg-slate-50 hover:bg-blue-100 text-center" data-user-id="{{ $user->id }}">
                            <td class="px-6">{{ $user->name }}</td>
                            <td class="p-2">{{ $user->email }}</td>
                            <td class="py-2">
                                <select name="role" class="role-select" data-user-id="{{ $user->id }}">
                                    <option value="admin" @if($user->role == 'admin') selected @endif>Admin</option>
                                    <option value="viewer" @if($user->role == 'viewer') selected @endif>Viewer</option>
                                    <option value="bhw" @if($user->role == 'bhw') selected @endif>BHW</option>
                                    <option value="new" @if($user->role == 'new') selected @endif>New</option>
                                </select>
                            </td>
                            <!-- <td class="p-2">{{ $user->created_at }}</td> -->
                            <td>
                                <a href="{{ route('users.edit', $user->id) }}">
                                    <x-secondary-button>
                                    Edit
                                    </x-secondary-button>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endauth
                <div class="mx-6 my-3">
                    {{ $users->links() }}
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

        // const userRows = document.querySelectorAll('.user-row');

        // userRows.forEach((row) => {
        //     const userId = row.getAttribute('data-user-id');

        //     row.addEventListener('click', () => {
        //         window.location.href = `/users/${userId}/view`;
        //     });
        // });

        document.getElementById('create-user-btn').addEventListener('click', function() {
            window.location.href = "{{ route('users.create') }}";
        });

        //Update the user Role
        document.querySelectorAll('.role-select').forEach(select => {
            var initialRole = select.value;

            select.addEventListener('change', function() {
                var userId = this.dataset.userId;
                var newRole = this.value;

                // Check if the user being edited is the same as the currently authenticated user
                var currentUser = '{{ Auth::id() }}'; // Get the ID of the currently authenticated user
                if (userId === currentUser) {
                    alert("You cannot change your own role.");
                    
                    // Reset the select element to its initial value
                    this.value = initialRole;
                } else {
                    // Ask for confirmation
                    if (confirm("Are you sure you want to change the role of this user?")) {
                        // Send AJAX request
                        fetch('/update-role/' + userId, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ role: newRole })
                        })
                        .then(response => {
                            if (response.ok) {
                                // Role updated successfully
                                alert('Role updated successfully');
                                location.reload();
                            } else {
                                // Error handling
                                console.error('Failed to update role');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    } else {
                        // Reset the select element to its initial value
                        this.value = initialRole;
                    }
                }
            });
        });
    </script>
</x-app-layout>