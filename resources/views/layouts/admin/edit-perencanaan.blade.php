@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-xl font-semibold">Edit Perencanaan Magang</h2>
        <form action="{{ route('admin.perencanaan.update', $perencanaan->id) }}" method="POST" id="editPerencanaanForm">
            @csrf
            @method('PUT')
            <div class="mt-8 mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
                <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ $perencanaan->user->name }}" disabled>
            </div>
            <div class="mb-4">
                <label for="jobdesk" class="block text-sm font-medium text-gray-700">Jobdesk</label>
                <select id="jobdesk" name="jobdesk" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3">
                    <option value="">-- Pilih Jobdesk --</option>
                    <option value="IT Support" {{ $perencanaan->jobdesk == 'IT Support' ? 'selected' : '' }}>IT Support</option>
                    <option value="IT Operation" {{ $perencanaan->jobdesk == 'IT Operation' ? 'selected' : '' }}>IT Operation</option>
                    <option value="Full Stack Developer" {{ $perencanaan->jobdesk == 'Full Stack Developer' ? 'selected' : '' }}>Full Stack Developer</option>
                    <option value="Web Developer" {{ $perencanaan->jobdesk == 'Web Developer' ? 'selected' : '' }}>Web Developer</option>
                    <option value="Mobile Developer" {{ $perencanaan->jobdesk == 'Mobile Developer' ? 'selected' : '' }}>Mobile Developer</option>
                    <option value="Data Science" {{ $perencanaan->jobdesk == 'Data Science' ? 'selected' : '' }}>Data Science</option>
                    <option value="Data Analyst" {{ $perencanaan->jobdesk == 'Data Analyst' ? 'selected' : '' }}>Data Analyst</option>
                    <option value="System Analyst" {{ $perencanaan->jobdesk == 'System Analyst' ? 'selected' : '' }}>System Analyst</option>
                    <option value="UI/UX" {{ $perencanaan->jobdesk == 'UI/UX' ? 'selected' : '' }}>UI/UX</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
                <input type="text" id="fee" name="fee" class="mt-1 block w-full rounded-md border shadow-sm py-2 px-3 @error('fee') border-red-500 @enderror"
                    value="{{ old('fee', $perencanaan->fee ? number_format($perencanaan->fee, 0, ',', '.') : '') }}">
                @error('fee')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-4 col-span-2">
                <div class="w-1/2">
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->tanggal_mulai }}">
                </div>
                <div class="w-1/2">
                    <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->tanggal_akhir }}">
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('daftar-perencanaan') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-900 transition duration-300">Batal</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-900 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const feeInput = document.getElementById('fee');
    const form = document.querySelector('#editPerencanaanForm');

    // Fungsi untuk format ke Rupiah
    function formatRupiah(angka, prefix = 'Rp ') {
        const numberString = angka.replace(/[^\d]/g, ''); // Hapus karakter selain angka
        const sisa = numberString.length % 3;
        let rupiah = numberString.substr(0, sisa);
        const ribuan = numberString.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            rupiah += (sisa ? '.' : '') + ribuan.join('.');
        }

        return prefix + rupiah;
    }

    // Format fee saat diketik
    feeInput.addEventListener('input', function (e) {
        e.target.value = formatRupiah(e.target.value);

        // Validasi untuk memastikan fee tidak melebihi 1 Miliar
        const numericFee = e.target.value.replace(/[^\d]/g, ''); // Hanya angka
        if (parseInt(numericFee) > 1000000000) {
            e.target.value = formatRupiah("1000000000"); // Set nilai maksimal jika lebih
        }
    });

    // Validasi dan alert saat form disubmit
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Mencegah pengiriman form untuk memeriksa validasi

        const jobdesk = document.getElementById('jobdesk').value;
        const start_date = document.getElementById('start_date').value;
        const end_date = document.getElementById('end_date').value;
        const numericFee = feeInput.value.replace(/[^\d]/g, ''); // Menghapus format

        // Validasi input
        if (!jobdesk || !start_date || !end_date) {
            Swal.fire({
                title: 'Perhatian!',
                text: 'Mohon lengkapi semua kolom yang wajib diisi.',
                icon: 'warning',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            });
            return; // Jika ada yang kosong, form tidak dikirim
        }

        if (parseInt(numericFee) > 1000000000) {
            Swal.fire({
                title: 'Perhatian!',
                text: 'Fee melebihi batas maksimum Rp 1 Miliar.',
                icon: 'warning',
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Tutup'
            });
        } else {
            // Jika validasi lulus, tampilkan alert sukses dan kirim form
            Swal.fire({
                title: 'Berhasil!',
                text: 'Perencanaan berhasil diperbarui.',
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            }).then(() => {
                form.submit(); // Kirim form setelah sukses
            });
        }
    });
</script>
@endsection
