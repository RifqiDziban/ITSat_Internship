@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">
            Edit Log Kegiatan Pekan {{ $pekan }}
        </h2>

        <form action="{{ route('jurnal-user.update', $jurnal) }}" method="POST" id="editJurnalForm">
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
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-tasks text-purple-600"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Task</h2>
                            <p class="text-gray-600 text-sm">Deskripsi kegiatan yang dilakukan</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="task" class="block text-sm font-medium text-gray-700 mb-2">Task</label>
                        <div class="relative">
                            <textarea name="task" id="task" rows="6"
                                class="w-full pl-4 pr-4 py-3 rounded-lg border border-gray-300 text-gray-700 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                required>{{ old('task', $jurnal->task) }}</textarea>
                        </div>
                        @error('task')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('jurnal-user') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                        Kembali
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

            Swal.fire({
                title: 'Memperbarui Jurnal',
                text: 'Sedang menyimpan perubahan...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();

                    // Submit form via AJAX
                    $.ajax({
                        url: $(this).attr('action'),
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Jurnal berhasil diperbarui',
                                icon: 'success',
                                confirmButtonColor: '#2563eb',
                                timer: 3000
                            }).then(() => {
                                window.location.href = '{{ route('jurnal-user') }}';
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
                }
            });
        });
    });
</script>
@endsection
