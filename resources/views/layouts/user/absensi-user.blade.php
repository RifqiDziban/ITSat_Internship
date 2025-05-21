@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    @if(isset($message))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ $message }}</p>
            </div>
            <a href="{{ route('perencanaan-user') }}" class="inline-block mt-2 text-blue-600 hover:text-blue-800">
                Buat Perencanaan Sekarang
            </a>
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
        @if(!isset($message) && isset($absensis))
            <div class="flex items-center gap-2">
                <a href="{{ route('add-absensi-user') }}">
                    <button class="bg-gray-900 text-white px-4 py-2 hover:bg-gray-900 rounded-md transition duration-300">
                        Tambah Absensi
                    </button>
                </a>
            </div>
        @endif
    </div>

    @if(!isset($message) && isset($absensis))
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-start">No</th>
                    <th class="py-3 px-6 text-start">Tanggal</th>
                    <th class="py-3 px-6 text-start">Jam Masuk</th>
                    <th class="py-3 px-6 text-start">Jam Keluar</th>
                    <th class="py-3 px-6 text-center">Keterangan</th>
                    <th class="py-3 px-6 text-start">Catatan</th>
                    <th class="py-3 px-6 text-start">Jobdesk</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($absensis as $absensi)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6 text-start">{{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="py-3 px-6 text-start">
                            {{ $absensi->keterangan === 'Hadir' ? ($absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '-') : '-' }}
                        </td>
                        <td class="py-3 px-6 text-start">
                            {{ $absensi->keterangan === 'Hadir' ? ($absensi->jam_keluar ? \Carbon\Carbon::parse($absensi->jam_keluar)->format('H:i') : '-') : '-' }}
                        </td>
                        <td class="py-3 px-6 text-center">
                            <span class="{{ $absensi->keterangan === 'Hadir' ? 'bg-green-100 text-green-800' : ($absensi->keterangan === 'Sakit' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }} py-1 px-3 rounded-full text-xs">
                                {{ $absensi->keterangan }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-start">
                            @if($absensi->keterangan !== 'Hadir')
                                <button onclick="showNoteModal('{{ $absensi->catatan }}', '{{ $absensi->perencanaan ? implode(", ", json_decode($absensi->perencanaan->jobdesk)) : "Tidak ada data" }}')"
                                        class="text-red-600 hover:text-red-800 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat
                                </button>
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-6 text-start">
                            @if($absensi->perencanaan)
                                {{ implode(', ', json_decode($absensi->perencanaan->jobdesk)) }}
                            @else
                                Tidak ada data
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- Note Modal -->
<div id="noteModal" class="fixed inset-0 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 w-11/12 md:w-1/2 max-w-2xl">
        <div class="bg-white rounded-lg shadow-xl border border-gray-300">
            <div class="bg-gray-100 px-4 py-3 border-b border-gray-300 rounded-t-lg flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Detail Catatan</h3>
            </div>
            <div class="p-4 bg-white border border-gray-200 rounded-b-lg">
                <div class="bg-gray-50 p-4 rounded border border-gray-200 min-h-[150px]">
                    <p id="noteContent" class="text-gray-700 whitespace-pre-line"></p>
                    <p class="mt-2 text-sm text-gray-600"><strong>Jobdesk:</strong> <span id="jobdeskContent"></span></p>
                </div>
            </div>
            <div class="px-4 py-3 bg-gray-50 text-right rounded-b-lg border-t border-gray-200">
                <button onclick="closeNoteModal()" class="px-4 py-2 bg-red-900 text-white rounded-md hover:bg-gray-900 transition duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Enhanced Note Modal Functions
    function showNoteModal(content, jobdesk) {
        document.getElementById('noteContent').textContent = content;
        document.getElementById('jobdeskContent').textContent = jobdesk;
        document.getElementById('noteModal').classList.remove('hidden');
    }

    function closeNoteModal() {
        document.getElementById('noteModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('noteModal');
        if (event.target == modal) {
            closeNoteModal();
        }
    }

    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Oke',
        });
    @endif
</script>
@endsection
