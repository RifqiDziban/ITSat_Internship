{{-- resources/views/layouts/admin/edit-perencanaan.blade.php --}}
@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-semibold mb-6">Edit Perencanaan Magang</h2>

    <form action="{{ route('admin.perencanaan.update', $perencanaan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
            <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->user->name }}" disabled>
        </div>

        <div class="mb-4">
            <label for="jobdesc" class="block text-sm font-medium text-gray-700">Jobdesk</label>
            <input type="text" id="jobdesc" name="jobdesc" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->jobdesk }}" disabled>
        </div>

        <div class="mb-4">
            <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
            <input type="text" id="fee" name="fee" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3"
    value="{{ $perencanaan->fee ? number_format($perencanaan->fee, 0, ',', '.') : '' }}">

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
            <a href="{{ route('daftar-perencanaan') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    const feeInput = document.getElementById('fee');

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
    });

    // Menghapus format "Rp" dan titik sebelum submit
    document.querySelector('form').addEventListener('submit', function () {
        const cleaned = feeInput.value.replace(/[^\d]/g, ''); // Menghapus "Rp" dan titik
        feeInput.value = cleaned; // Pastikan hanya angka yang terkirim
    });
</script>

@endsection
