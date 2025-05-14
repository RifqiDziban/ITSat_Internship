@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-6 transform transition-all duration-300 hover:shadow-xl">
        <!-- Header Section dengan Gradien -->
        <div class="flex items-center gap-4 mb-8 bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl">
            <div class="bg-white p-3 rounded-full shadow-md">
                <i class="fas fa-star text-4xl text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Penilaian Magang</h2>
                <p class="text-gray-600 mt-1">Lihat detail penilaian magang Anda</p>
            </div>
        </div>

        <!-- Informasi Periode dengan Animasi -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl p-6 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-lg">Periode Magang</h3>
                    <p class="text-blue-100 mt-1">Januari - Juni 2024</p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Nilai dengan Card Modern -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card Nilai Akhir -->
            <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Nilai Akhir</h3>
                    <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded-full">Total</span>
                </div>
                <div class="flex items-baseline mb-4">
                    <span class="text-3xl font-bold text-gray-900">0</span>
                    <span class="ml-2 text-sm text-gray-500">/100</span>
                </div>
                <div class="relative pt-1">
                    <div class="overflow-hidden h-2 text-xs flex rounded-full bg-gray-100">
                        <div class="transition-all duration-500 ease-out shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-blue-500 to-indigo-600" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <!-- Card Status -->
            <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Status Penilaian</h3>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-medium">
                        Pending
                    </span>
                </div>
            </div>
            
            <!-- Card Unduh -->
            <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Unduh Penilaian</h3>
                </div>
                <button class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-download"></i>
                    Unduh PDF
                </button>
            </div>
        </div>
    </div>
</div>
@endsection