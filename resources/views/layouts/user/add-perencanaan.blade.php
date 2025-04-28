@extends('components.user-layout')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h2 class="text-xl font-semibold">Lengkapi Perencanaan Magang</h2>
            <form action="{{ route('user.perencanaan.store') }}" method="POST">
                @csrf
                <div class="mt-8 mb-4">
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ auth()->user()->name }}" disabled>
                </div>
                <div class="mb-4">
                    <label for="jobdesk" class="block text-sm font-medium text-gray-700">Jobdesk</label>
                    <select name="jobdesk" id="jobdesk" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3">
                        <option value="">-- Pilih Jobdesk --</option>
                        <option value="IT Support">IT Support</option>
                        <option value="IT Operation">IT Operation</option>
                        <option value="Full Stack Developer">Full Stack Developer</option>
                        <option value="Web Developer">Web Developer</option>
                        <option value="Mobile Developer">Mobile Developer</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Data Analyst">Data Analyst</option>
                        <option value="System Analyst">System Analyst</option>
                        <option value="UI/UX">UI/UX</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" required>
                </div>

                <div class="mb-4">
                    <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" required>
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <a href="{{ route('perencanaan-user') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">Batal</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Simpan</button>
                </div>
            </form>
        </div>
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

                    // Validasi jobdesk, tanggal mulai, tanggal selesai
                    if ($('#jobdesk').val() === "") {
                        isValid = false;
                        $('#jobdesk').addClass('border-red-500');
                        $('#jobdesk').after('<span class="text-red-500 text-sm">Jobdesk harus diisi</span>');
                    }

                    if ($('#tanggal_mulai').val() === "") {
                        isValid = false;
                        $('#tanggal_mulai').addClass('border-red-500');
                        $('#tanggal_mulai').after('<span class="text-red-500 text-sm">Tanggal mulai harus diisi</span>');
                    }

                    if ($('#tanggal_akhir').val() === "") {
                        isValid = false;
                        $('#tanggal_akhir').addClass('border-red-500');
                        $('#tanggal_akhir').after('<span class="text-red-500 text-sm">Tanggal selesai harus diisi</span>');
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
                                text: 'Perencanaan magang berhasil disimpan.',
                                icon: 'success',
                                confirmButtonColor: '#2563eb',
                                confirmButtonText: 'Oke',
                                timer: 2500,
                                timerProgressBar: true
                            }).then(() => {
                                // Kembali ke halaman perencanaan-user setelah notifikasi
                                window.location.href = '{{ route("perencanaan-user") }}';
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
@endsection
