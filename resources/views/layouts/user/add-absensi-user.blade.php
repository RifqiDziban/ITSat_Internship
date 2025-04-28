@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Absensi</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Tambah Data Kehadiran</p>

        <!-- Form to add attendance -->
        <form action="{{ route('store-absensi-user') }}" method="POST">
            @csrf  <!-- CSRF protection -->

            <div class="space-y-6">
                <div class="grid sm:grid-cols-3 grid-cols-1 gap-6">
                    <div>
                        <label for="keterangan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Keterangan</label>
                        <select name="keterangan" id="keterangan" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3">
                            <option value="">-- Pilih Keterangan --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                        </select>
                        @error('keterangan')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_masuk" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_masuk') }}">
                        @error('jam_masuk')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_keluar" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="jam_keluar" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_keluar') }}">
                        @error('jam_keluar')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="relative h-12 pt-3 mb-4">
                    <input type="date" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full pl-10 p-5" name="tanggal" value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('absensi-user') }}">
                        <button type="button" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                            Kembali
                        </button>
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function () {
                // Submit form pakai AJAX
                $('form').on('submit', function (e) {
                    e.preventDefault(); // Prevent default form submission

                    // Reset border dan pesan error sebelumnya
                    $('input, select').removeClass('border-red-500');
                    $('span.text-red-500').remove();

                    // Ambil data dari form
                    let formData = new FormData(this);
                    let actionUrl = $(this).attr('action');

                    let isValid = true;

                    // Validasi keterangan, jam masuk, jam keluar, tanggal
                    if ($('#keterangan').val() === "") {
                        isValid = false;
                        $('#keterangan').addClass('border-red-500');
                        $('#keterangan').after('<span class="text-red-500 text-sm">Keterangan harus diisi</span>');
                    }

                    if ($('#jam_masuk').val() === "") {
                        isValid = false;
                        $('#jam_masuk').addClass('border-red-500');
                        $('#jam_masuk').after('<span class="text-red-500 text-sm">Jam masuk harus diisi</span>');
                    }

                    if ($('#jam_keluar').val() === "") {
                        isValid = false;
                        $('#jam_keluar').addClass('border-red-500');
                        $('#jam_keluar').after('<span class="text-red-500 text-sm">Jam keluar harus diisi</span>');
                    }

                    if ($('input[name="tanggal"]').val() === "") {
                        isValid = false;
                        $('input[name="tanggal"]').addClass('border-red-500');
                        $('input[name="tanggal"]').after('<span class="text-red-500 text-sm">Tanggal harus diisi</span>');
                    }

                    if (!isValid) {
                        Swal.fire({
                            title: 'Perhatian!',
                            text: 'Mohon lengkapi semua kolom yang wajib diisi.',
                            icon: 'warning',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Oke',
                        });
                        return; // Stop form submission if validation fails
                    }

                    // Jika validasi lulus, lanjutkan dengan AJAX
                    $.ajax({
                        url: actionUrl,
                        method: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            // Jika sukses, tampilkan pemberitahuan
                            Swal.fire({
                                title: 'Data Telah Ditambahkan',
                                text: 'Absensi berhasil disimpan.',
                                icon: 'success',
                                confirmButtonColor: '#2563eb',
                                confirmButtonText: 'Oke',
                                timer: 2500,
                                timerProgressBar: true
                            }).then(() => {
                                // Kembali ke halaman absensi-user setelah notifikasi
                                window.location.href = '{{ route("absensi-user") }}';
                            });
                        },
                        error: function (xhr) {
                            // Tangani error jika ada
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyimpan data.',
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
