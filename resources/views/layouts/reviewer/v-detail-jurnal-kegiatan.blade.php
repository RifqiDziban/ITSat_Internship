@extends('components.reviewer-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-end items-center mb-3">
            <a href="{{ route('reviewer.v-data-jurnal-kegiatan', $user->id) }}"
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                <p>{{ session('success') }}</p>
            </div>
        @endif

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
                            <h3 class="font-semibold text-gray-800">Blok</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">Blok {{ $blockNumber }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-calendar-alt text-red-600 mr-3"></i>
                            <h3 class="font-semibold text-gray-800">Rentang Waktu</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base">
                            {{ $blockStartDate->format('d M Y') }} s.d. {{ $blockEndDate->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('reviewer.approve-journal-block', $blockNumber) }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">

                    <div class="space-y-6 mb-8">
                        @for ($week = $pekanStart; $week <= $pekanEnd; $week++)
                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-tasks text-red-600 mr-3"></i>
                                    <h3 class="font-semibold text-gray-800">TASK Pekan {{ $week }}</h3>
                                </div>

                                <div class="bg-white rounded-lg p-4 border border-gray-100 mb-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <p class="text-sm text-gray-500">
                                            Tanggal: {{ $jurnalsByWeek[$week]['tanggal_mulai']->format('d M Y') }} -
                                            {{ $jurnalsByWeek[$week]['tanggal_akhir']->format('d M Y') }}
                                        </p>
                                        @if($jurnalsByWeek[$week]['exists'])
                                            <span class="px-2 py-1 text-xs rounded-full {{ $jurnalsByWeek[$week]['data']->status === 'approved' ? 'bg-green-100 text-green-800' : ($jurnalsByWeek[$week]['data']->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ $jurnalsByWeek[$week]['data']->status === 'approved' ? 'Disetujui' : ($jurnalsByWeek[$week]['data']->status === 'rejected' ? 'Ditolak' : 'Belum verifikasi') }}
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                                Belum diisi
                                            </span>
                                        @endif
                                    </div>

                                    @if($jurnalsByWeek[$week]['exists'])
                                        <p class="text-gray-700 break-words leading-relaxed text-sm sm:text-base">
                                            {{ $jurnalsByWeek[$week]['data']->task }}
                                        </p>

                                        @if($jurnalsByWeek[$week]['data']->reviewer_comment)
                                            <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <p class="text-sm font-medium text-gray-700 mb-1">Komentar Reviewer:</p>
                                                <p class="text-sm text-gray-600">{{ $jurnalsByWeek[$week]['data']->reviewer_comment }}</p>
                                            </div>
                                        @endif
                                    @else
                                        <p class="text-gray-400 italic text-sm sm:text-base">
                                            Tidak ada data jurnal untuk pekan ini
                                        </p>
                                    @endif
                                </div>

                                @if($jurnalsByWeek[$week]['exists'])
                                <div class="mt-4">
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Verifikasi</label>
                                        <div class="flex items-center space-x-4">
                                            <div class="flex items-center">
                                                <input id="approve-{{ $week }}" name="status[{{ $week }}]" type="radio" value="approve"
                                                    class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                                                    {{ $jurnalsByWeek[$week]['data']->status === 'approved' ? 'checked' : '' }}>
                                                <label for="approve-{{ $week }}" class="ml-2 block text-sm text-gray-700">
                                                    Setujui
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="reject-{{ $week }}" name="status[{{ $week }}]" type="radio" value="reject"
                                                    class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                                                    {{ $jurnalsByWeek[$week]['data']->status === 'rejected' ? 'checked' : '' }}>
                                                <label for="reject-{{ $week }}" class="ml-2 block text-sm text-gray-700">
                                                    Tolak
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="comment-container-{{ $week }}" class="mb-4 hidden">
                                        <label for="comment-{{ $week }}" class="block text-sm font-medium text-gray-700 mb-1">
                                            Komentar (wajib jika menolak)
                                        </label>
                                        <textarea id="comment-{{ $week }}" name="comments[{{ $week }}]" rows="3"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                            placeholder="Berikan alasan penolakan...">{{ $jurnalsByWeek[$week]['data']->reviewer_comment ?? '' }}</textarea>
                                    </div>
                                </div>
                                @endif
                            </div>
                        @endfor
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('reviewer.v-data-jurnal-kegiatan', $user->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-gray-300 transition-all">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show/hide comment fields based on radio selection
        @for ($week = $pekanStart; $week <= $pekanEnd; $week++)
            if(document.getElementById('reject-{{ $week }}')) {
                // Initial state
                toggleCommentField({{ $week }});

                // Add event listeners
                document.getElementById('approve-{{ $week }}').addEventListener('change', function() {
                    toggleCommentField({{ $week }});
                });
                document.getElementById('reject-{{ $week }}').addEventListener('change', function() {
                    toggleCommentField({{ $week }});
                });
            }
        @endfor

        function toggleCommentField(week) {
            const rejectRadio = document.getElementById('reject-' + week);
            const commentContainer = document.getElementById('comment-container-' + week);

            if(rejectRadio.checked) {
                commentContainer.classList.remove('hidden');
                commentContainer.querySelector('textarea').required = true;
            } else {
                commentContainer.classList.add('hidden');
                commentContainer.querySelector('textarea').required = false;
            }
        }
    });
</script>
@endsection
