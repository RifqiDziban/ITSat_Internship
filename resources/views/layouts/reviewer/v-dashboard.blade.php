@extends('components.reviewer-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Dashboard
        </h1>
        <p class="text-gray-600">Wellcome, {{ Auth::user()->name }}!</p>
    </div>
    
    <div class="mb-8 bg-[#1C2938] p-6 rounded-lg shadow-md">
        <p class="text-2xl text-center text-white">
            Selamat datang di Aplikasi Internship ITsat! Monitoring dan mengelola kegiatan para anak magang untuk mengoptimalkan pengalaman magang mereka.
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Lihat Daftar Perencanaan</p>
                </div>
            </div>
        </a>

        <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Lihat Absensi</p>
                    <p class="text-gray-500 text-sm">Monitoring kehadiran anak magang</p>
                </div>
            </div>
        </a>
        
        <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Lihat Jurnal Kegiatan</p>
                    <p class="text-gray-500 text-sm">Monitoring kegiatan anak magang</p>
                </div>
            </div>
        </a>
        
        <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Edit Profile</p>
                    <p class="text-gray-500 text-sm">Update informasi pribadi</p>
                </div>
            </div>
        </a>
    </div>

    <div class="mb-4 bg-white border-l-4 border-[#1C2938] p-6 rounded-lg shadow-md">

    </div>
</div>
@endsection