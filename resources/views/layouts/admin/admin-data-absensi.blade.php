@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
        <div class="flex items-center gap-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin-download-rekap-absensi', ['userId' => $absensis[0]->user_id]) }}"
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-300 text-sm sm:text-base shadow-sm">
                    <i class="fas fa-download mr-2"></i>
                    Unduh Rekap
                </a>
            </div>
            <a href="{{ route('admin-daftar-absensi') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <div class="max-h-[600px] overflow-y-auto">
            <table class="w-full table-auto">
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-start">No</th>
                    <th class="py-3 px-6 text-start">Nama</th>
                    <th class="py-3 px-6 text-start">Tanggal</th>
                    <th class="py-3 px-6 text-start">Jam Masuk</th>
                    <th class="py-3 px-6 text-start">Jam Keluar</th>
                    <th class="py-3 px-6 text-center">Keterangan</th>
                    <th class="py-3 px-6 text-start">Catatan</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($absensis as $absensi)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 text-start">{{ $absensi->user->name }}</td>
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
                            <button onclick="showNoteModal('{{ $absensi->catatan }}', '{{ $absensi->perencanaan->jobdesk ?? 'Tidak ada data' }}')"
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
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('admin-edit-absensi', $absensi->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form id="delete-form-{{ $absensi->id }}" action="{{ route('admin-delete-absensi', ['id' => $absensi->id, 'userId' => $absensi->user_id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="w-4 ml-2 transform hover:text-red-500 hover:scale-110" title="Delete" onclick="confirmDelete({{ $absensi->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="noteModal" class="fixed inset-0 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 w-11/12 md:w-1/2 max-w-2xl">
        <div class="bg-white rounded-lg shadow-xl border border-gray-300">
            <div class="bg-gray-100 px-4 py-3 border-b border-gray-300 rounded-t-lg flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Detail Catatan</h3>
            </div>
            <div class="p-4 bg-white border border-gray-200 rounded-b-lg">
                <div class="bg-gray-50 p-4 rounded border border-gray-200 min-h-[150px]">
                    <p id="noteContent" class="text-gray-700 whitespace-pre-line"></p>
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

    // Delete confirmation
    function confirmDelete(absensiId) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Data ini akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + absensiId).submit();
            }
        });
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
