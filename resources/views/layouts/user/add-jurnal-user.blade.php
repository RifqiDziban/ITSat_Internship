@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">
            {{ isset($jurnal) ? 'Edit Log Kegiatan' : 'Tambah Log Kegiatan' }}
        </h2>

        <form action="{{ isset($jurnal) ? route('jurnal-user.update', ['id' => $jurnal->id, 'pekan' => $jurnal->pekan_ke]) : route('jurnal-user.store') }}" method="POST" id="jurnalForm">
            @csrf
            @if(isset($jurnal))
                @method('PUT')
            @endif
            <div class="space-y-6">
                <!-- Hidden input for perencanaan_id -->
                <input type="hidden" name="perencanaan_id" value="{{ isset($jurnal) ? $jurnal->perencanaan_id : $perencanaan->id }}">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="pekan" class="block text-sm font-medium text-gray-700 mb-1">Pekan ke</label>
                        <input type="text" name="pekan" id="pekan" value="{{ old('pekan', isset($jurnal) ? $jurnal->pekan_ke : $pekan ?? '') }}" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100" readonly>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-1 gap-6">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100"
                               value="{{ old('tanggal_mulai', isset($tanggal_mulai) ? $tanggal_mulai->format('Y-m-d') : '') }}" readonly>
                    </div>

                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm bg-gray-100"
                               value="{{ old('tanggal_akhir', isset($tanggal_akhir) ? $tanggal_akhir->format('Y-m-d') : '') }}" readonly>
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
                        <div class="flex justify-between items-center mb-2">
                            <label for="task" class="block text-sm font-medium text-gray-700">Task</label>
                            <button type="button" id="editTaskBtn" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                        <div class="relative">
                            <textarea name="task" id="task" rows="4"
                                class="w-full pl-4 pr-4 py-3 rounded-lg border border-gray-300 text-gray-700 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-gray-100"
                                required readonly>{{ old('task', isset($jurnal) ? $jurnal->task : '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('jurnal-user') }}">
                        <button type="button" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                            Kembali
                        </button>
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        {{ isset($jurnal) ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </form>

        <!-- SweetAlert Script -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function () {
                // Fungsi untuk mengaktifkan/menonaktifkan edit task
                $('#editTaskBtn').click(function() {
                    const textarea = $('#task');
                    const isReadonly = textarea.prop('readonly');

                    if (isReadonly) {
                        textarea.prop('readonly', false)
                               .removeClass('bg-gray-100')
                               .addClass('bg-white');
                        $(this).html('<i class="fas fa-times mr-1"></i> Batal');
                    } else {
                        textarea.prop('readonly', true)
                               .removeClass('bg-white')
                               .addClass('bg-gray-100');
                        $(this).html('<i class="fas fa-edit mr-1"></i> Edit');
                    }
                });

                // Submit form pakai AJAX
                $('#jurnalForm').on('submit', function (e) {
                    e.preventDefault();

                    // Reset border dan pesan error sebelumnya
                    $('textarea').removeClass('border-red-500');
                    $('span.text-red-500').remove();

                    // Ambil data dari form
                    let formData = new FormData(this);
                    let actionUrl = $(this).attr('action');
                    let isEdit = {{ isset($jurnal) ? 'true' : 'false' }};

                    let isValid = true;

                    // Validasi task
                    if ($('#task').val().trim() === "") {
                        isValid = false;
                        $('#task').addClass('border-red-500');
                        $('#task').after('<span class="text-red-500 text-sm">Task harus diisi</span>');
                    }

                    if (!isValid) {
                        Swal.fire({
                            title: 'Perhatian!',
                            text: 'Mohon lengkapi semua kolom yang wajib diisi.',
                            icon: 'warning',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Oke',
                        });
                        return;
                    }

                    // Jika validasi lulus, lanjutkan dengan AJAX
                    $.ajax({
                        url: actionUrl,
                        method: isEdit ? 'PUT' : 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            Swal.fire({
                                title: isEdit ? 'Data Telah Diperbarui' : 'Data Telah Ditambahkan',
                                text: isEdit ? 'Jurnal berhasil diperbarui.' : 'Jurnal berhasil disimpan.',
                                icon: 'success',
                                confirmButtonColor: '#2563eb',
                                confirmButtonText: 'Oke',
                                timer: 2500,
                                timerProgressBar: true
                            }).then(() => {
                                window.location.href = '{{ route("jurnal-user") }}';
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                title: 'Gagal!',
                                text: isEdit ? 'Terjadi kesalahan saat memperbarui data.' : 'Terjadi kesalahan saat menyimpan data.',
                                icon: 'error',
                                confirmButtonColor: '#dc2626',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    });
                });
            });
        </script>
    </div>
</div>
@endsection
