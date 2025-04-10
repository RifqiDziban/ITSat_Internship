@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <form class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow-md space-y-8">
        
        <!-- Profile Photo and Buttons -->
        <div class="flex items-center gap-6">
            <div class="flex flex-col items-center">
                <img src="https://via.placeholder.com/150" alt="Profile Photo" class="w-30 h-30 rounded-full object-cover border-2">
            </div>
            <div class="flex gap-4">
                <button type="button" class="bg-gray-600 text-white py-2 px-4 rounded hover:bg-gray-700">
                    Upload Photo
                </button>
            </div>
        </div>

        <!-- Form Fields -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-gray-900 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Nama Lengkap" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Email" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Asal Kampus</label>
                <input type="text" name="asal_kampus" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Asal Kampus" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">No Handphone</label>
                <input type="text" name="no_handphone" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="No Handphone" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Tempat Lahir" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Alamat</label>
                <input type="text" name="alamat" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Alamat Lengkap" />
            </div>
            <div>
                <label class="block text-gray-900 mb-1">Jenis Kelamin</label>
                <select name="gender" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-1">
            <div>
                <label class="block text-gray-900 mb-1">Password</label>
                <small class="text-gray-500 italic">*Silahkan masukkan jika ingin mengganti password</small>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-400" placeholder="Password" />
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-lg hover:bg-blue-500 transition-all duration-300">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
