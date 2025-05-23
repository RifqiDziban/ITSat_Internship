@extends('components.reviewer-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-end items-center mb-3">
            <a href="{{ route('reviewer.v-data-jurnal-kegiatan', $user->id) }}"
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 sm:p-8">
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-week text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Bulan</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">{{ $startOfMonth->format('F Y') }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-alt text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Rentang Waktu Bulanan</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">
                            {{ $startOfMonth->format('d M Y') }} s.d.
                            {{ $endOfMonth->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="space-y-6 mb-8">
                    @foreach($jurnalsByWeek as $pekan => $jurnals)
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-tasks text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">TASK</h3>
                        </div>
                        @foreach($jurnals as $jurnal)
                        <div class="bg-white rounded-lg p-4 border border-gray-100 mb-4">
                            <div class="flex justify-between items-start mb-2">
                                <p class="text-sm text-gray-500">
                                    Pekan {{ $pekan }}
                                </p>
                                <span class="px-2 py-1 text-xs rounded-full {{ $jurnal->status === 'approved' ? 'bg-green-100 text-green-800' : ($jurnal->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ $jurnal->status === 'approved' ? 'Disetujui' : ($jurnal->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </div>
                            <p class="text-gray-700 break-words leading-relaxed text-sm sm:text-base">
                                {{ $jurnal->task }}
                            </p>
                            @if($jurnal->reviewer_comment)
                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                <p class="text-sm font-medium text-gray-700">Komentar Reviewer:</p>
                                <p class="text-sm text-gray-600 mt-1">{{ $jurnal->reviewer_comment }}</p>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>

                <!-- Form Komentar -->
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h3 class="font-semibold text-gray-800 mb-4">Berikan Komentar</h3>
                    <form action="{{ route('reviewer.add-comment', $jurnal->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Komentar</label>
                            <textarea name="comment" id="comment" rows="4" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500"
                                placeholder="Masukkan komentar Anda di sini..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-4">
                            <button type="submit" name="status" value="approved"
                                class="px-2 py-1 bg-blue-500 text-white text-xs rounded hover:bg-gray-900 transition-colors duration-300">
                                <i class="fas fa-check mr-1"></i>Setujui
                            </button>
                            <button type="submit" name="status" value="rejected"
                                class="px-2 py-1 bg-red-500 text-white text-xs rounded hover:bg-gray-900 transition-colors duration-300">
                                <i class="fas fa-times mr-1"></i>Tolak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection