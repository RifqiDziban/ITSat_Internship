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

        @if($penilaian)
        <!-- Informasi Periode dengan Animasi -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl p-6 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-lg">Periode Magang</h3>
                    <p class="text-blue-100 mt-1">{{ $penilaian->perencanaan->tanggal_mulai }} - {{ $penilaian->perencanaan->tanggal_akhir }}</p>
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
                    <span class="text-3xl font-bold text-gray-900">{{ $penilaian->total_nilai }}</span>
                    <span class="ml-2 text-sm text-gray-500">/100</span>
                </div>
                <div class="relative pt-1">
                    <div class="overflow-hidden h-2 text-xs flex rounded-full bg-gray-100">
                        <div class="transition-all duration-500 ease-out shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center
                            @if($penilaian->total_nilai < 50) bg-red-500
                            @elseif($penilaian->total_nilai < 75) bg-yellow-500
                            @else bg-green-500 @endif"
                            style="width: {{ $penilaian->total_nilai }}%">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Status -->
            <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Status Penilaian</h3>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2
                        @if($penilaian->status == 'completed') bg-green-500
                        @else bg-yellow-500 animate-pulse @endif rounded-full">
                    </div>
                    <span class="px-3 py-1
                        @if($penilaian->status == 'completed') bg-green-100 text-green-700
                        @else bg-yellow-100 text-yellow-700 @endif rounded-full text-sm font-medium">
                        {{ ucfirst($penilaian->status) }}
                    </span>
                </div>
            </div>

            <!-- Card Unduh -->
            <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Unduh Penilaian</h3>
                </div>
                <a href="{{ route('user.download.nilai', $penilaian->id) }}" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-download"></i>
                    Unduh PDF
                </a>
            </div>
        </div>
        @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Anda belum memiliki penilaian magang. Silakan hubungi admin untuk informasi lebih lanjut.
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
