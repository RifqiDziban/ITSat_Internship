@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <form class="mx-auto p-4 bg-white shadow-md space-y-5 text-xl font-extrabold">
        <i class="fas fa-user mr-3"></i>Profil Admin
    </form>
</div>
<div class="container mx-auto px-4 py-8">
    <form id="profileForm" action="{{ route('profile-admin.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto p-6 bg-white rounded-xl shadow-md space-y-8">
        @csrf
        <div class="flex flex-col sm:flex-row items-center gap-6">
            <div class="flex flex-col items-center">
                <img
                    id="profileImage"
                    src="{{ $profile->photo_profile ? Storage::url($profile->photo_profile) : 'https://via.placeholder.com/150' }}"
                    alt="Profile Photo"
                    class="w-32 h-32 sm:w-40 sm:h-40 rounded-full object-cover border-2 border-gray-300 shadow"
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
                    class="inline-flex items-center px-4 py-3 bg-blue-700 text-white text-sm font-medium rounded-md shadow hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Update Foto
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-gray-900 mb-1">Nama Lengkap</label>
                <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email }}" disabled class="w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">No Handphone</label>
                <input type="text" name="no_handphone" value="{{ old('no_handphone', $profile->no_handphone) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm @error('no_handphone') border-red-500 @enderror">
                @error('no_handphone')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm @error('tempat_lahir') border-red-500 @enderror">
                @error('tempat_lahir')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm @error('tanggal_lahir') border-red-500 @enderror">
                @error('tanggal_lahir')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm @error('alamat') border-red-500 @enderror">
                @error('alamat')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Jenis Kelamin</label>
                <select name="gender" class="w-full border border-gray-300 rounded-md p-2 shadow-sm @error('gender') border-red-500 @enderror">
                    <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-1">
            <div>
                <label class="block text-gray-900 mb-1">Password</label>
                <small class="text-gray-500 italic">*Silahkan masukkan jika ingin mengganti password</small>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-lg hover:bg-blue-500 transition-all duration-300">Update</button>
        </div>
    </form>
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
                        timer: 2500,
                        timerProgressBar: true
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

        // ✅ Preview foto langsung saat dipilih
        $('#photoProfile').on('change', function (e) {
            const [file] = this.files;
            if (file) {
                const previewUrl = URL.createObjectURL(file);
                $('#profileImage').attr('src', previewUrl);
            }
        });
    });
    </script>
</div>
@endsection
