@extends('components.admin-layout')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold mb-6">Add New User</h2>

    @if ($errors->any())
    <div class="bg-red-200 text-red-800 p-4 rounded-md mb-4">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form id="addUserForm" action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="name" id="name" class="mt-1 p-2 w-full border rounded-md" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="mt-1 p-2 w-full border rounded-md" required>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="mt-1 p-2 w-full border rounded-md" required>
        </div>

        <div class="mb-4">
            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
            <select name="role" id="role" class="mt-1 p-2 w-full border rounded-md" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
                <option value="reviewer">Reviewer</option>
            </select>
        </div>

        <div class="flex pt-5 justify-end gap-2">
            <a href="{{ route('users.index') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">Batal</a>
            <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">Simpan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('addUserForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    // validasi gagal
                    return response.json().then(data => {
                        throw data;
                    });
                }
                return response.json();
            })
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "{{ route('users.index') }}";
                });
            })
            .catch(error => {
                // Kalau error validasi
                let messages = '';
                if (error.errors) {
                    Object.values(error.errors).forEach(function(msgArray) {
                        msgArray.forEach(function(msg) {
                            messages += msg + '<br>';
                        });
                    });
                } else {
                    messages = 'Terjadi kesalahan.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    html: messages
                });
            });
    });
</script>
@endsection
