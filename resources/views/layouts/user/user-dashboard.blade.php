@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Dashboard
        </h1>
        <p class="text-gray-600 mt-1">Welcome, <span class="font-medium text-[#B6252A]">{{ Auth::user()->name }}</span>!</p>
    </div>
    <div class="mb-8 bg-[#1C2938] p-4 sm:p-6 rounded-lg shadow-md">
        <p class="text-lg sm:text-2xl text-center text-white leading-relaxed">
            Selamat datang di Aplikasi Internship ITsat! Melalui aplikasi ini, Anda dapat mengelola dan melihat kegiatan magang Anda untuk mengoptimalkan pengalaman magang Anda.
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('user-perencanaan') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Lihat Perencanaan</p>
                </div>
            </div>
        </a>

        <a href="{{ route('user-add-absensi') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Tambah Absensi</p>
                    <p class="text-gray-500 text-sm">Catat kehadiran hari ini</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('user-jurnal-kegiatan') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Tambah Log Kegiatan</p>
                    <p class="text-gray-500 text-sm">Catat kegiatan minggu ini</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('user-profile') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Edit Profil</p>
                    <p class="text-gray-500 text-sm">Update informasi pribadi</p>
                </div>
            </div>
        </a>
    </div>

    <div class="mb-4 bg-white border-l-4 border-[#1C2938] p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-800 mb-4">Panduan Penggunaan Aplikasi</h3>
            <div class="text-gray-700 space-y-2">
                <p class="font-medium">Untuk memulai penggunaan aplikasi, silakan ikuti langkah-langkah berikut:</p>
                <ol class="list-decimal list-inside space-y-1 ml-2">
                    <li>Lengkapi data profil Anda di halaman <a href="{{ route('user-profile') }}" class="underline hover:text-gray-900">Edit Profil</a></li>
                    <li>Buat perencanaan kegiatan magang Anda di halaman <a href="{{ route('user-perencanaan') }}" class="underline hover:text-gray-900">Lihat Perencanaan</a></li>
                    <li>Setelah melengkapi profil dan perencanaan, Anda dapat mengakses fitur:</li>
                    <ul class="list-disc list-inside ml-6 space-y-1">
                        <li>Absensi harian untuk mencatat kehadiran</li>
                        <li>Log kegiatan untuk laporan taks mingguan</li>
                        <li>Upload Laporan Karya untuk laporan akhir magang</li>
                    </ul>
                </ol>
                <p class="mt-2 text-sm italic">Pastikan semua data yang Anda masukkan akurat dan sesuai dengan kegiatan magang Anda.</p>
        </div>
    </div>
</div>
@endsection