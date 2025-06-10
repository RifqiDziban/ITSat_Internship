@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-4">
            Edit Jurnal Kegiatan
        </h2>

        @if($jurnal->status === 'rejected' && $jurnal->reviewer_comment)
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Komentar Reviewer</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <p>{{ $jurnal->reviewer_comment }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('user-jurnal-kegiatan.update', $jurnal) }}" method="POST" id="editJurnalForm">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Hidden inputs -->
                <input type="hidden" name="pekan" value="{{ $pekan }}">
                <input type="hidden" name="tanggal_mulai" value="{{ $tanggal_mulai->format('Y-m-d') }}">
                <input type="hidden" name="tanggal_akhir" value="{{ $tanggal_akhir->format('Y-m-d') }}">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pekan ke</label>
                        <input type="text" value="{{ $pekan }}" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        @php
                            $statusClass = [
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'pending' => 'bg-yellow-100 text-yellow-800'
                            ][$jurnal->status];

                            $statusText = [
                                'approved' => 'Diterima',
                                'rejected' => 'Ditolak',
                                'pending' => 'Belum verifikasi'
                            ][$jurnal->status];
                        @endphp
                        <div class="h-12 flex items-center px-3 rounded-md w-full text-sm {{ $statusClass }}">
                            {{ $statusText }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="text" value="{{ $tanggal_mulai->format('d-M-Y') }}" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                        <input type="text" value="{{ $tanggal_akhir->format('d-M-Y') }}" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100" readonly>
                    </div>
                </div>

                <!-- Task Section -->
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-tasks text-red-600"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Task</h2>
                            <p class="text-gray-600 text-sm">Deskripsikan kegiatan yang dilakukan</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="task" class="block text-sm font-medium text-gray-700 mb-2">Task</label>
                        <div class="relative">
                            <textarea name="task" id="task" rows="6"
                                class="w-full pl-4 pr-4 py-3 rounded-lg border border-gray-300 text-gray-700 focus:outline-none focus:border-gray-900 focus:ring-1"
                                required inputmode="text" maxlength="10000">{{ old('task', $jurnal->task) }}</textarea>
                        </div>
                        @error('task')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('user-jurnal-kegiatan') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Show success message if redirected with success status
        @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#2563eb',
            timer: 3000
        });
        @endif

        $('#editJurnalForm').on('submit', function(e) {
            e.preventDefault();

            if ($('#task').val().trim() === "") {
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Task harus diisi',
                    icon: 'warning',
                    confirmButtonColor: '#2563eb',
                });
                return;
            }

            // Submit form via AJAX
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Log Kegiatan berhasil diperbarui',
                        icon: 'success',
                        confirmButtonColor: '#2563eb',
                        timer: 3000
                    }).then(() => {
                        window.location.href = '{{ route('user-jurnal-kegiatan') }}';
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat memperbarui data',
                        icon: 'error',
                        confirmButtonColor: '#dc2626'
                    });
                }
            });
        });
    });
</script>
@endsection
