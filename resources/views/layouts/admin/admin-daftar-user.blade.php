@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-center">Managemen Account</h1>
    <p class="text-gray-500 text-center mb-8">Kelola Data User</p>

    @if(session('add_success'))
    <div id="alert" class="bg-blue-500 text-white text-center py-2 px-4 mb-4 rounded-md">
        {{ session('add_success') }}
    </div>
    @endif

    @if(session('edit_success'))
    <div id="alert" class="bg-yellow-500 text-white text-center py-2 px-4 mb-4 rounded-md">
        {{ session('edit_success') }}
    </div>
    @endif

    @if(session('delete_success'))
    <div id="alert" class="bg-red-500 text-white text-center py-2 px-4 mb-4 rounded-md">
        {{ session('delete_success') }}
    </div>
    @endif

    <script>
        setTimeout(() => {
            document.getElementById('alert')?.style.display = 'none';
        }, 3000);
    </script>

    <!-- Search and Add User -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <!-- Add User Button - Will be on top in mobile, right in desktop -->
        <div class="w-full md:w-auto mb-4 md:mb-0 order-1 md:order-2">
            <a href="{{ route('users.add') }}" class="block w-full md:w-auto">
                <button class="w-full md:w-auto bg-[#B6252A] text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                    <i class="fas fa-plus mr-2"></i> Tambah User
                </button>
            </a>
        </div>
        <!-- Search Input - Will be below in mobile, left in desktop -->
        <div class="w-full md:w-1/3 order-2 md:order-1">
            <input type="text" id="searchInput" placeholder="Search users..." class="w-full px-4 py-2 rounded-md border border-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900">
        </div>
    </div>

    <!-- User Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <div class="max-h-[600px] overflow-y-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-200 sticky top-0 z-10">
                    <tr class="text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">Name</th>
                        <th class="py-3 px-6 text-left">Email</th>
                        <th class="py-3 px-6 text-left">Role</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="userTableBody" class="text-gray-600 text-sm font-light">
                    @foreach($users as $user)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6 text-left">{{ $user->name }}</td>
                        <td class="py-3 px-6 text-left">{{ $user->email }}</td>
                        <td class="py-3 px-6 text-left">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{
                                    $user->role == 'admin' ? 'bg-green-100 text-green-800' :
                                    ($user->role == 'reviewer' ? 'bg-yellow-100 text-yellow-800' :
                                    'bg-blue-100 text-blue-800')
                                }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex item-center justify-center">
                                <a href="{{ route('users.edit', $user->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteUser({{ $user->id }})" class="w-4 ml-2 transform hover:text-red-500 hover:scale-110" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function deleteUser(userId) {
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "User akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/users/${userId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Gagal menghapus user');
                            }
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire(
                                'Berhasil!',
                                'User berhasil dihapus.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        })
                        .catch(error => {
                            Swal.fire(
                                'Error!',
                                error.message,
                                'error'
                            );
                        });
                }
            })
        }

        // Fungsi pencarian
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#userTableBody tr');

            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const role = row.querySelector('td:nth-child(4) span').textContent.toLowerCase();

                if (name.includes(searchValue) || email.includes(searchValue) || role.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

</div>
@endsection
