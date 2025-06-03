@extends('components.admin-layout')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header with Back Button -->
        <div class="mb-6">
            <div class="flex justify-end">
                <a href="{{ route('admin-detail-jurnal-kegiatan', $jurnal->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>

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

            <!-- Task Section -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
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

                <form id="editJurnalForm" action="{{ route('admin-update-jurnal-kegiatan', $jurnal->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-tasks text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Task Kegiatan</h3>
                            <p class="text-gray-600 text-sm">Detail tugas yang dikerjakan</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <textarea name="task" id="task" rows="8" class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-200" required>{{ old('task', $jurnal->task) }}</textarea>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-300 shadow-sm">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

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

            <!-- Delete Section -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-trash-alt text-red-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg">Hapus Jurnal</h3>
                        <p class="text-gray-600 text-sm">Aksi ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                <form id="deleteJurnalForm" action="{{ route('admin-delete-jurnal-kegiatan', $jurnal->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-300 shadow-sm">
                        <i class="fas fa-trash mr-2"></i> Hapus Jurnal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('editJurnalForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menyimpan perubahan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "{{ route('admin-detail-jurnal-kegiatan', $jurnal->id) }}";
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menyimpan data',
                        icon: 'error',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                });
            }
        });
    });

    function confirmDelete() {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Jurnal ini akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteJurnalForm');

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "{{ route('admin-data-jurnal-kegiatan', $jurnal->user_id) }}";
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menghapus data',
                        icon: 'error',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                });
            }
        });
    }

    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif
</script>
@endsection
