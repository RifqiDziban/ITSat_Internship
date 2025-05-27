@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section with Breadcrumb -->
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
        </nav>

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                    Profil Admin
                </h1>
                <p class="text-gray-600 mt-2">Kelola data profil Anda dengan aman dan mudah</p>
            </div>
        </div>
    </div>

    <!-- Main Form Section -->
    <form id="profileForm" action="{{ route('profile-admin.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        @csrf

        <!-- Profile Image Section -->
        <div class="bg-gradient-to-r from-red-50 to-gray-50 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="relative group">
                    <div class="relative">
                        <img
                            id="profileImage"
                            src="{{ $profile->photo_profile ? Storage::url($profile->photo_profile) : 'https://via.placeholder.com/150' }}"
                            alt="Profile Photo"
                            class="w-32 h-32 sm:w-40 sm:h-40 rounded-full object-cover border-4 border-white shadow-lg transition-all duration-300 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 rounded-full bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 bg-white px-3 py-1 rounded-full shadow-md text-xs font-medium text-gray-700">
                        {{ Auth::user()->role }}
                    </div>
                </div>
                <div class="flex flex-col items-center sm:items-start gap-3">
                    <h3 class="text-xl font-bold text-gray-800">{{ Auth::user()->name }}</h3>
                    <p class="text-gray-600 text-sm">{{ Auth::user()->email }}</p>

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
                        class="inline-flex items-center px-6 py-2.5 bg-white text-gray-700 text-sm font-medium rounded-full shadow-md hover:bg-gray-50 hover:shadow-lg transition-all duration-300 border border-gray-200 mt-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Update Foto Profil
                    </button>
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                </div>
            </div>
        </div>

        <!-- Form Fields Section -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Personal Information Card -->
                <div class="space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-red-100 p-2 rounded-full mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Informasi Pribadi</h2>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Nama Lengkap
                        </label>
                        <input type="text" value="{{ Auth::user()->name }}" disabled
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Email
                        </label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" disabled
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            No Handphone
                        </label>
                        <input type="text" name="no_handphone" value="{{ old('no_handphone', $profile->no_handphone) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300"
                            placeholder="+62">
                    </div>
                </div>

                <!-- Additional Information Card -->
                <div class="space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-red-100 p-2 rounded-full mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Informasi Tambahan</h2>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Tempat Lahir
                        </label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300">
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Jenis Kelamin
                        </label>
                        <select name="gender"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300">
                            <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Full Width Field -->
                <div class="md:col-span-2 form-group">
                    <label class="block text-gray-700 font-medium mb-2 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Alamat
                    </label>
                    <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat) }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300"
                        placeholder="Masukkan alamat lengkap">
                </div>
            </div>

            <!-- Password Section -->
            <div class="mt-8 p-6 bg-gradient-to-r from-red-50 to-gray-50 rounded-xl border border-gray-200">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 p-2 rounded-full mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Keamanan Akun</h2>
                </div>
                <div class="form-group">
                    <label class="block text-gray-700 font-medium mb-2 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        Password Baru
                    </label>
                    <small class="text-gray-500 block mb-2">*Kosongkan jika tidak ingin mengubah password</small>
                    <div class="relative">
                        <input type="password" name="password" id="passwordInput"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-1 focus:ring-red-200 transition-all duration-300 pr-10">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="eyeIcon">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2">
                        <div class="flex items-center mb-1">
                            <div id="strengthIndicator" class="h-2 w-full bg-gray-200 rounded-full overflow-hidden">
                                <div id="strengthBar" class="h-full transition-all duration-500 w-0"></div>
                            </div>
                        </div>
                        <p id="strengthText" class="text-xs text-gray-500">Kekuatan password: <span id="strengthMessage">-</span></p>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end space-x-4">
                <button type="button" onclick="window.location.reload()"
                    class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-300 flex items-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Batal
                </button>
                <button type="submit"
                    class="px-8 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all duration-300 flex items-center shadow-lg hover:shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    // Password strength indicator
    $('#passwordInput').on('input', function() {
        const password = $(this).val();
        const strengthBar = $('#strengthBar');
        const strengthMessage = $('#strengthMessage');

        // Reset
        strengthBar.removeClass('bg-red-500 bg-yellow-500 bg-green-500');
        strengthBar.css('width', '0%');

        if (password.length === 0) {
            strengthMessage.text('-');
            return;
        }

        // Calculate strength
        let strength = 0;

        // Length
        if (password.length > 7) strength += 1;
        if (password.length > 11) strength += 1;

        // Contains numbers
        if (/\d/.test(password)) strength += 1;

        // Contains special chars
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 1;

        // Contains both lower and upper case
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;

        // Update UI
        let width = 0;
        let color = '';
        let message = '';

        if (strength <= 1) {
            width = 25;
            color = 'bg-red-500';
            message = 'Lemah';
        } else if (strength <= 3) {
            width = 50;
            color = 'bg-yellow-500';
            message = 'Sedang';
        } else if (strength <= 4) {
            width = 75;
            color = 'bg-blue-500';
            message = 'Kuat';
        } else {
            width = 100;
            color = 'bg-green-500';
            message = 'Sangat Kuat';
        }

        strengthBar.addClass(color);
        strengthBar.css('width', width + '%');
        strengthMessage.text(message);
    });

    // Toggle password visibility
    window.togglePasswordVisibility = function() {
        const passwordInput = $('#passwordInput');
        const eyeIcon = $('#eyeIcon');

        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            eyeIcon.html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />');
        } else {
            passwordInput.attr('type', 'password');
            eyeIcon.html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />');
        }
    };

    // Submit form pakai AJAX
    $('#profileForm').on('submit', function (e) {
        e.preventDefault();

        // Reset border dan pesan error sebelumnya
        $('input, select').removeClass('border-red-500');
        $('span.text-red-500').remove();

        let formData = new FormData(this);
        let actionUrl = $(this).attr('action');

        // Show loading indicator
        const submitButton = $(this).find('button[type="submit"]');
        const originalButtonText = submitButton.html();
        submitButton.html(`
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memproses...
        `);
        submitButton.prop('disabled', true);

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
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Oke',
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                }).then(() => {
                    // Refresh page to show updated data
                    window.location.reload();
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (let field in errors) {
                        const errorMessage = errors[field][0];
                        const fieldElement = $(`[name=${field}]`);
                        fieldElement.addClass('border-red-500');
                        fieldElement.next('span').remove();
                        fieldElement.after(`<span class="text-red-500 text-sm mt-1 block">${errorMessage}</span>`);
                    }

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
                        confirmButtonText: 'Tutup',
                        showClass: {
                            popup: 'animate__animated animate__headShake'
                        }
                    });
                }
            },
            complete: function() {
                // Restore button
                submitButton.html(originalButtonText);
                submitButton.prop('disabled', false);
            }
        });
    });

    // Preview foto langsung saat dipilih
    $('#photoProfile').on('change', function (e) {
        const [file] = this.files;
        if (file) {
            if (file.size > 2 * 1024 * 1024) { // 2MB limit
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Ukuran maksimal foto profil adalah 2MB.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
                $(this).val(''); // Clear the file input
                return;
            }

            const previewUrl = URL.createObjectURL(file);
            $('#profileImage').attr('src', previewUrl);

            // Show success message
            Swal.fire({
                title: 'Foto Profil Diubah',
                text: 'Klik Simpan Perubahan untuk menyimpan foto baru.',
                icon: 'success',
                confirmButtonColor: '#ef4444',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
});
</script>
@endsection
