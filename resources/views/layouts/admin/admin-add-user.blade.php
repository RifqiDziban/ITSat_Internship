@extends('components.admin-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 bg-[#CD3F3E]">
                <h2 class="text-2xl font-bold text-white">Tambah Users Baru</h2>
            </div>

            @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 m-4" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form id="addUserForm" action="{{ route('users.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" name="name" id="name" class="w-full pl-10 px-4 py-2 border border-gray-400 rounded-lg transition duration-200" required>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" id="email" class="w-full pl-10 px-4 py-2 border border-gray-400 rounded-lg transition duration-200" required>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="password" class="w-full pl-10 pr-10 px-4 py-2 border border-gray-400 rounded-lg transition duration-200" required minlength="8">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" class="toggle-password text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div id="passwordError" class="text-red-500 text-sm mt-1 hidden">Password harus minimal 8 karakter</div>
                    </div>

                    <div class="space-y-2">
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-tag text-gray-400"></i>
                            </div>
                            <select name="role" id="role" class="w-full pl-10 px-4 py-2 border border-gray-400 rounded-lg transition duration-200" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                                <option value="reviewer">Reviewer</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Button Group -->
                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('users.index') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Toggle Password Visibility
        $('.toggle-password').click(function() {
            const passwordInput = $(this).closest('.relative').find('input');
            const icon = $(this).find('i');
            
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Reset error states
            $('#passwordError').addClass('hidden');
            $('#password').removeClass('border-red-500');

            // Validasi password
            const password = $('#password').val();
            if (password.length < 8) {
                $('#password').addClass('border-red-500');
                $('#passwordError').removeClass('hidden');
                Swal.fire({
                    title: 'Password Tidak Valid!',
                    text: 'Password harus minimal 8 karakter',
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                return;
            }

            const form = this;
            const formData = new FormData(form);

            $.ajax({
                url: form.action,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('users.index') }}";
                    });
                },
                error: function(xhr) {
                    let messages = '';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        Object.values(xhr.responseJSON.errors).forEach(function(msgArray) {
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
                }
            });
        });
    });
</script>
@endsection
