@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <form id="profileForm" action="{{ route('profile-user.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto p-6 bg-white rounded-xl shadow-md space-y-8">
        @csrf
        <div class="flex items-center gap-6">
            <div class="flex flex-col items-center">
                <!-- Menampilkan foto profil -->
                <img id="profileImage" src="{{ $profile->photo_profile ? Storage::url($profile->photo_profile) : 'https://via.placeholder.com/150' }}" alt="Profile Photo" class="w-30 h-30 rounded-full object-cover border-2">
            </div>
            <div class="flex gap-4">
                <!-- Input untuk memilih foto -->
                <input type="file" name="photo_profile" id="photoProfile" class="py-2 px-4 rounded" accept="image/*">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-gray-900 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $profile->nama_lengkap) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" disabled class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Asal Kampus</label>
                <input type="text" name="asal_kampus" value="{{ old('asal_kampus', $profile->asal_kampus) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">No Handphone</label>
                <input type="text" name="no_handphone" value="{{ old('no_handphone', $profile->no_handphone) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat) }}" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Jenis Kelamin</label>
                <select name="gender" class="w-full border border-gray-300 rounded-md p-2 shadow-sm">
                    <option value="Laki-laki" {{ $profile->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $profile->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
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

    <!-- Alert Container -->
    <div id="alertContainer" class="fixed top-5 right-5 w-96 hidden">
        <div id="successAlert" class="bg-green-500 text-white p-4 rounded-lg shadow-md mb-4 opacity-0 transition-all duration-500">
            <strong>Success!</strong> Foto profil telah diperbarui.
        </div>
        <div id="errorAlert" class="bg-red-500 text-white p-4 rounded-lg shadow-md mb-4 opacity-0 transition-all duration-500">
            <strong>Error!</strong> Terjadi kesalahan saat memperbarui foto profil.
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#profileForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        let actionUrl = $(this).attr('action');

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $('#successAlert').removeClass('opacity-0 hidden').addClass('opacity-100');
                setTimeout(() => {
                    $('#successAlert').removeClass('opacity-100').addClass('opacity-0');
                }, 3000);
            },
            error: function (xhr) {
                $('#errorAlert').removeClass('opacity-0 hidden').addClass('opacity-100');
                setTimeout(() => {
                    $('#errorAlert').removeClass('opacity-100').addClass('opacity-0');
                }, 3000);
            }
        });
    });
});
</script>
@endsection
