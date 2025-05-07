@extends('components.user-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-user-circle mr-3 text-blue-600"></i>
                Profil Mahasiswa
            </h1>
            <p class="text-gray-600 mt-2">Kelola informasi profil</p>
        </div>

        <!-- Main Form Section -->
        <form id="profileForm" action="{{ route('profile-user.store') }}" method="POST" enctype="multipart/form-data" 
            class="bg-white rounded-2xl shadow-lg overflow-hidden">
            @csrf
            
            <!-- Profile Image Section -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8">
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
                            class="inline-flex items-center px-6 py-3 bg-white text-blue-700 text-sm font-medium rounded-full shadow-lg hover:bg-blue-50 transition-all duration-300"
                        >
                            <i class="fas fa-camera mr-2"></i>
                            Update Foto
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Fields Section -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Personal Information -->
                    <div class="space-y-6">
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
                            <label class="block text-gray-700 font-medium mb-2">Asal Kampus</label>
                            <input type="text" name="asal_kampus" value="{{ old('asal_kampus', $profile->asal_kampus) }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 font-medium mb-2">No Handphone</label>
                            <input type="text" name="no_handphone" value="{{ old('no_handphone', $profile->no_handphone) }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="space-y-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Tambahan</h2>

                        <div class="form-group">
                            <label class="block text-gray-700 font-medium mb-2">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir) }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 font-medium mb-2">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                            <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat) }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 font-medium mb-2">Jenis Kelamin</label>
                            <select name="gender" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-400 transition-all duration-300">
                                <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="mt-8 p-6 bg-gray-50 rounded-xl">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Ubah Password</h2>
                    <div class="form-group">
                        <label class="block text-gray-700 font-medium mb-2">Password Baru</label>
                        <small class="text-gray-500 block mb-2">*Kosongkan jika tidak ingin mengubah password</small>
                        <input type="password" name="password" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-600 transition-all duration-300">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end">
                    <button type="submit" 
                        class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    // Submit form pakai AJAX
    $('#profileForm').on('submit', function (e) {
        e.preventDefault();

        // Reset border dan pesan error sebelumnya
        $('input, select').removeClass('border-red-500');
        $('span.text-red-500').remove();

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
                        fieldElement.after(`<span class="text-red-500 text-sm">${errorMessage}</span>`);
                    }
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
            const previewUrl = URL.createObjectURL(file);
            $('#profileImage').attr('src', previewUrl);
        }
    });
});
</script>
@endsection