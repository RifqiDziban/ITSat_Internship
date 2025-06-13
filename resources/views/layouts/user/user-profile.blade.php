@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Profil Mahasiswa
        </h1>
        <p class="text-gray-600">Kelola data profil Anda!</p>
    </div>

    <!-- Main Form Section -->
    <form id="profileForm" action="{{ route('user-profile.store') }}" method="POST" enctype="multipart/form-data"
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

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Asal Kampus</label>
                        <input type="text" name="asal_kampus" value="{{ old('asal_kampus', $profile->asal_kampus) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            inputmode="text" maxlength="100">
                        @error('asal_kampus')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $profile->jurusan) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            inputmode="text" maxlength="100">
                        @error('jurusan')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Semester</label>
                        <input type="text" name="semester" value="{{ old('semester', $profile->semester) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            inputmode="numeric" pattern="[0-9]*" maxlength="2">
                        @error('semester')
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
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            inputmode="text" maxlength="75">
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
                        <option value="">Jenis Kelamin</option>
                        <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                        <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                            @error('gender')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                    </div>

                    <div class="mt-3">
                        <label class="block text-gray-700 font-medium mb-1">Alamat <span class="text-xs text-gray-500 italic">*sesuai ktp</span></label>
                        <textarea name="alamat" rows="3"
                        class="w-full px-4 py-9 rounded-lg border border-gray-400 transition-all duration-300"
                        inputmode="text" maxlength="255">{{ old('alamat', $profile->alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Lama Magang</label>
                        <input type="text" name="lama_magang" value="{{ old('lama_magang', $profile->lama_magang) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300"
                            placeholder="Contoh: 3 bulan" maxlength="50">
                        @error('lama_magang')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- KTP Section -->
            <div class="mt-8 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Upload KTP</h2>

                @if($profile->ktp_path)
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">KTP yang sudah diupload:</p>
                    <div class="flex items-center">
                        <div class="flex items-center">
                            <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div class="ml-2">
                                <a href="{{ Storage::url($profile->ktp_path) }}" target="_blank" class="text-blue-600 hover:underline">
                                    Lihat KTP
                                </a>
                                <p class="text-xs text-gray-500">{{ basename($profile->ktp_path) }}</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">Silakan upload file baru untuk mengupdate KTP</p>
                </div>
                @endif

                <div id="ktp-upload-container" class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors duration-300">
                    <div id="ktp-dropzone" class="space-y-2">
                        <svg id="ktp-upload-icon" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div id="ktp-file-info" class="hidden">
                            <div class="flex items-center justify-center">
                                <svg id="ktp-file-icon" class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <div class="ml-2 text-left">
                                    <p id="ktp-file-name" class="text-sm font-medium text-gray-900 truncate max-w-xs"></p>
                                    <p id="ktp-file-size" class="text-xs text-gray-500"></p>
                                </div>
                            </div>
                        </div>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="ktp" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                <span>{{ $profile->ktp_path ? 'Update file KTP' : 'Upload file KTP' }}</span>
                                <input id="ktp" name="ktp" type="file" class="sr-only" accept=".jpg,.jpeg,.png,.pdf">
                            </label>
                            <p class="pl-1">atau drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 italic"> *JPG, JPEG, PNG, PDF (Max. 2MB)</p>
                    </div>
                </div>
                @error('ktp')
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
                    class="px-8 py-3 bg-[#B6252A] text-white rounded-lg hover:bg-gray-900 transition-all duration-300 flex items-center">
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

    // Restrict semester to digits only
    $('input[name="semester"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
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
            'asal_kampus', 'jurusan', 'semester',
            'no_handphone', 'tempat_lahir', 'tanggal_lahir',
            'gender', 'alamat','lama_magang'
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

        // Validasi KTP (hanya jika belum ada)
        if (!$('input[name="ktp"]')[0].files.length && !$('#ktp-file-info').is(':visible') && !'{{ $profile->ktp_path }}') {
            isValid = false;
            $('#ktp-upload-container').append('<span class="error-message text-red-500 text-sm">KTP Perlu di Upload!</span>');
        }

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
                    text: response.message,
                    icon: 'success',
                    confirmButtonColor: '#2563eb',
                    confirmButtonText: 'Oke',
                }).then(() => {
                    window.location.reload();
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
                        text: 'Harap perbaiki kesalahan pada data.',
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

    // Handle KTP file upload UI
    const ktpInput = document.getElementById('ktp');
    const ktpDropzone = document.getElementById('ktp-dropzone');
    const ktpUploadIcon = document.getElementById('ktp-upload-icon');
    const ktpFileInfo = document.getElementById('ktp-file-info');
    const ktpFileName = document.getElementById('ktp-file-name');
    const ktpFileSize = document.getElementById('ktp-file-size');
    const ktpFileIcon = document.getElementById('ktp-file-icon');

    // Handle file selection
    ktpInput.addEventListener('change', function(e) {
        if (this.files.length) {
            const file = this.files[0];
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'File KTP harus berformat JPG, JPEG, PNG atau PDF',
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                this.value = ''; // Reset input file
                return;
            }
            // Validasi ukuran file (2MB)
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
            updateKTPFileInfo(file);
        }
    });

    // Handle drag and drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        ktpDropzone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        ktpDropzone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        ktpDropzone.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        ktpDropzone.classList.add('border-blue-400');
    }

    function unhighlight() {
        ktpDropzone.classList.remove('border-blue-400');
    }

    ktpDropzone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            const file = files[0];
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'File KTP harus berformat JPG, JPEG, atau PNG',
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                return;
            }
            // Validasi ukuran file (2MB)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar!',
                    text: 'Ukuran file maksimal 2MB',
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                return;
            }
            ktpInput.files = files;
            updateKTPFileInfo(files[0]);
        }
    }

    function updateKTPFileInfo(file) {
        ktpUploadIcon.classList.add('hidden');
        ktpFileInfo.classList.remove('hidden');

        ktpFileName.textContent = file.name;
        ktpFileSize.textContent = formatFileSize(file.size);

        // Set icon based on file type
        if (file.type.includes('image')) {
            ktpFileIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />';
        } else if (file.type.includes('pdf')) {
            ktpFileIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />';
        } else {
            ktpFileIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />';
        }
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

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
});
</script>
@endsection
