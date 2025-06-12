@extends('components.reviewer-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Profil Reviewer
        </h1>
        <p class="text-gray-600">Kelola data profil Anda!</p>
    </div>

    <!-- Main Form Section -->
    <form id="profileForm" action="{{ route('reviewer-profile.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white rounded-2xl shadow-lg overflow-hidden">
        @csrf

        <!-- Profile Image Section -->
        <div class="bg-gray-200 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="relative group">
                    <img
                        id="profileImage"
                        src="{{ $profile->photo_profile ? Storage::url($profile->photo_profile) : 'https://via.placeholder.com/150' }}"
                        alt="Profile Photo"
                        class="w-32 h-32 sm:w-40 sm:h-40 rounded-full object-cover border-4 border-white shadow-lg transition-transform duration-300 group-hover:scale-105"
                    >
                </div>
                <div class="flex flex-col items-center sm:items-start gap-2">
                    <input
                        type="file"
                        name="photo_profile"
                        id="photoProfile"
                        accept="image/*"
                        class="hidden"
                    >
                    <button
                        type="button"
                        onclick="document.getElementById('photoProfile').click();"
                        class="inline-flex items-center px-6 py-3 bg-white text-gray-700 text-sm font-medium rounded-full shadow-lg hover:bg-gray-50 transition-all duration-300"
                    >
                        <i class="fas fa-camera mr-2"></i>
                        Update Foto
                    </button>
                    <small class="text-gray-500 mt-1 italic">*Max 2MB</small>
                </div>
            </div>
        </div>

        <!-- Form Fields Section -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Personal Information -->
                <div class="space-y-3">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Pribadi</h2>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                        <input type="text" value="{{ Auth::user()->name }}" disabled
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" disabled
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">No Handphone</label>
                        <input type="text" name="no_handphone" value="{{ old('no_handphone', $profile->no_handphone) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            inputmode="numeric" pattern="[0-9]*" maxlength="15">
                        @error('no_handphone')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="space-y-3">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Tambahan</h2>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300" inputmode="text" maxlength="75">
                        @error('tempat_lahir')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        @error('tanggal_lahir')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Jenis Kelamin</label>
                        <select name="gender"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                            <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                <textarea name="alamat" rows="3"
                    class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300" inputmode="text" maxlength="255">{{ old('alamat', $profile->alamat) }}</textarea>
                @error('alamat')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Section -->
            <div class="mt-8 p-6 bg-gray-50 rounded-xl">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Ubah Password</h2>
                <div class="form-group">
                    <label class="block text-gray-700 font-medium mb-2">Password Baru</label>
                    <small class="text-gray-500 block mb-2">*Kosongkan jika tidak ingin mengubah password</small>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-600 transition-all duration-300" inputmode="text" maxlength="255" minlength="8">
                        <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg id="eyeOpen" class="w-5 hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path>
                            </svg>
                            <svg id="eyeClosed" class="w-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"></path>
                                <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"></path>
                                <path d="M3 3l18 18"></path>
                            </svg>
                        </button>
                    </div>
                    <div id="passwordError" class="text-red-500 text-sm mt-1 hidden">Password harus minimal 8 karakter</div>
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-[#CD3F3E] text-white rounded-lg hover:bg-gray-900 transition-all duration-300 flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Update
                </button>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    // Restrict phone number to digits only
    $('input[name="no_handphone"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Toggle Password Visibility
    $('#togglePassword').on('click', function() {
        const passwordField = $('#password');
        const eyeOpen = $('#eyeOpen');
        const eyeClosed = $('#eyeClosed');

        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            eyeOpen.removeClass('hidden');
            eyeClosed.addClass('hidden');
        } else {
            passwordField.attr('type', 'password');
            eyeOpen.addClass('hidden');
            eyeClosed.removeClass('hidden');
        }
    });

    // Submit form pakai AJAX
    $('#profileForm').on('submit', function (e) {
        e.preventDefault();

        // Reset border dan pesan error sebelumnya
        $('input, select, textarea').removeClass('border-red-500');
        $('.error-message').remove();
        $('#passwordError').addClass('hidden');

        // Check if all required fields are filled
        const requiredFields = [
            'no_handphone', 'tempat_lahir', 'tanggal_lahir',
            'gender', 'alamat'
        ];

        let isValid = true;
        requiredFields.forEach(field => {
            const element = $(`[name="${field}"]`);
            if ((!element.val() || element.val().trim() === '')) {
                isValid = false;
                element.addClass('border-red-500');
                element.after('<span class="error-message text-red-500 text-sm">Kolom ini harus diisi</span>');
            }
        });

        // Validasi password jika diisi
        const password = $('#password').val();
        if (password && password.length < 8) {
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

        if (!isValid) {
            Swal.fire({
                title: 'Data Belum Lengkap!',
                text: 'Harap lengkapi semua kolom yang wajib diisi.',
                icon: 'error',
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Tutup'
            });

            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.border-red-500').first().offset().top - 100
            }, 500);
            return;
        }

        let formData = new FormData(this);
        let actionUrl = $(this).attr('action');

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Profil berhasil diperbarui.',
                    icon: 'success',
                    confirmButtonColor: '#2563eb',
                    confirmButtonText: 'Oke',
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (let field in errors) {
                        const errorMessage = errors[field][0];
                        const fieldElement = $(`[name="${field}"]`);
                        fieldElement.addClass('border-red-500');
                        fieldElement.after(`<span class="error-message text-red-500 text-sm">${errorMessage}</span>`);
                    }

                    Swal.fire({
                        title: 'Data Belum Lengkap!',
                        text: 'Harap perbaiki kesalahan pada form.',
                        icon: 'error',
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Tutup'
                    });

                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: $('.border-red-500').first().offset().top - 100
                    }, 500);
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan server.',
                        icon: 'error',
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Tutup'
                    });
                }
            }
        });
    });

    // Preview foto langsung saat dipilih
    $('#photoProfile').on('change', function (e) {
        const [file] = this.files;
        if (file) {
            // Validasi ukuran file (2MB = 2 * 1024 * 1024 bytes)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar!',
                    text: 'Ukuran file maksimal 2MB',
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                this.value = ''; // Reset input file
                return;
            }
            const previewUrl = URL.createObjectURL(file);
            $('#profileImage').attr('src', previewUrl);
        }
    });
});
</script>
@endsection
