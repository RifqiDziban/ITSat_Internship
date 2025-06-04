@extends('components.admin-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <div class="mb-6">
            <div class="flex justify-end">
                <a href="{{ route('admin-data-jurnal-kegiatan', $user->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        <!-- Main Content -->
        <div class="space-y-6">
            <!-- Status Section -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Status Log Kegiatan</h3>
                        </div>
                    </div>
                    @php
                        $statusColors = [
                            'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-800'],
                            'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-800'],
                            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800']
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$jurnal->status]['bg'] }} {{ $statusColors[$jurnal->status]['text'] }}">
                        {{ $jurnal->status === 'approved' ? 'Diterima' : ($jurnal->status === 'rejected' ? 'Ditolak' : 'Belum verifikasi') }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <!-- User Info Card -->
                <div class="bg-red-50 rounded-xl p-6 mb-8 border border-red-100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-red-600"></i>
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
                            <i class="fas fa-calendar-week text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Pekan</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">Pekan ke-{{ $jurnal->pekan_ke }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-alt text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Tanggal Mulai - Akhir</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">
                            {{ \Carbon\Carbon::parse($jurnal->tanggal_mulai)->format('d M Y') }} s.d.
                            {{ \Carbon\Carbon::parse($jurnal->tanggal_akhir)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <!-- Task Section -->
                <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200 mb-8">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-tasks text-red-600 mr-3"></i>
                        <h3 class="font-semibold text-gray-800">Task</h3>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-gray-100">
                        <div class="max-h-[300px] overflow-y-auto pr-2">
                            <p class="text-gray-700 whitespace-pre-line leading-relaxed text-sm sm:text-base">
                                {{ $jurnal->task }}
                            </p>
                        </div>
                    </div>
                </div>
                @if($jurnal->status === 'rejected' && $jurnal->reviewer_comment)
                <div class="mt-4 bg-red-50 rounded-lg p-4 border border-red-100">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-comment-alt text-red-600 mr-2"></i>
                        <h4 class="font-medium text-gray-800">Komentar Reviewer</h4>
                    </div>
                    <p class="text-gray-700 text-sm sm:text-base">{{ $jurnal->reviewer_comment }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
