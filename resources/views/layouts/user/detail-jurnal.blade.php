@extends('components.user-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header with Back Button -->
        <div class="mb-6">
            <div class="flex justify-end">
                <a href="{{ route('jurnal-user') }}" 
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="space-y-6">
            <!-- Task Section -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-tasks text-blue-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg">Task Kegiatan</h3>
                        <p class="text-gray-600 text-sm">Detail tugas yang dikerjakan</p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-100">
                    <p class="text-gray-700 break-words leading-relaxed text-sm sm:text-base">
                        {{ $jurnal->task }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

