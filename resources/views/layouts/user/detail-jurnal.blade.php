@extends('components.user-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-book-open mr-3 text-blue-600"></i>
                        Detail Jurnal Kegiatan
                    </h1>
                    <p class="text-gray-600 mt-2 text-sm sm:text-base">Informasi lengkap tentang jurnal kegiatan Anda</p>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('jurnal-user') }}" 
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Task Section -->
            <div class="p-4 sm:p-8">
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-full flex items-center justify-center mr-3 sm:mr-4">
                            <i class="fas fa-tasks text-blue-600 text-lg sm:text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Task</h2>
                            <p class="text-gray-600 text-sm sm:text-base">Deskripsi tugas yang diberikan</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <p class="text-gray-700 whitespace-pre-wrap break-words leading-relaxed text-sm sm:text-base">{{ $jurnal->task }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
