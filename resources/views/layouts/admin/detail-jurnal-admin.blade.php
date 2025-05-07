@extends('components.admin-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-2">
                <div class="flex justify-end">
                    <a href="#" 
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Jurnal Information Section -->
            <div class="p-4 sm:p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Informasi Jurnal</h2>
                        <p class="text-gray-600 text-sm sm:text-base">Detail kegiatan mahasiswa</p>
                    </div>
                </div>

                <!-- User Info Card -->
                <div class="bg-blue-50 rounded-xl p-6 mb-8 border border-blue-100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Mahasiswa</h3>
                            <p class="text-gray-600 text-sm">{{ $user->name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Jurnal Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-week text-blue-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Pekan</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">Pekan ke-{{ $jurnal->pekan_ke }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-alt text-blue-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Periode</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">
                            {{ \Carbon\Carbon::parse($jurnal->tanggal_mulai)->format('d M Y') }} s.d. 
                            {{ \Carbon\Carbon::parse($jurnal->tanggal_akhir)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <!-- Task Section -->
                <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-tasks text-blue-600 mr-3"></i>
                        <h3 class="font-semibold text-gray-800">Task</h3>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-gray-100">
                        <p class="text-gray-700 whitespace-pre-wrap break-words leading-relaxed text-sm sm:text-base">
                            {{ $jurnal->task }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
