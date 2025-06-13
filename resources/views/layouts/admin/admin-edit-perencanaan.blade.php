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
                <label class="block text-sm font-medium text-gray-700">Jobdesk (Pilih 1-5)</label>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @php
                        $jobdesks = [
                            'IT Support', 'IT Operation', 'Full Stack Developer',
                            'Web Developer', 'Mobile Developer', 'Data Science',
                            'Data Analyst', 'System Analyst', 'UI/UX', 'IT Enterprise', 'IT Governance'
                        ];
                        $selectedJobdesks = $perencanaan->jobdesk ? explode(', ', $perencanaan->jobdesk) : [];
                    @endphp

                    @foreach ($jobdesks as $job)
                        <div class="flex items-center">
                            <input type="checkbox" id="jobdesk_{{ $loop->index }}" name="jobdesk[]" value="{{ $job }}"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                {{ in_array($job, old('jobdesk', $selectedJobdesks)) ? 'checked' : '' }}>
                            <label for="jobdesk_{{ $loop->index }}" class="ml-2 block text-sm text-gray-700">
                                {{ $job }}
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('jobdesk')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                @error('jobdesk.*')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <span id="jobdesk-error" class="text-red-500 text-sm hidden">Pilih minimal 1 dan maksimal 5 jobdesk</span>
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
                <a href="{{ route('admin-daftar-perencanaan') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">Batal</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white rounded-md hover:bg-gray-900 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const feeInput = document.getElementById('fee');
    const form = document.querySelector('#editPerencanaanForm');

    function formatRupiah(angka, prefix = 'Rp ') {
        const numberString = angka.replace(/[^\d]/g, '');
        const sisa = numberString.length % 3;
        let rupiah = numberString.substr(0, sisa);
        const ribuan = numberString.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            rupiah += (sisa ? '.' : '') + ribuan.join('.');
        }

        return prefix + rupiah;
    }

    feeInput.addEventListener('input', function (e) {
        e.target.value = formatRupiah(e.target.value);

        const numericFee = e.target.value.replace(/[^\d]/g, '');
        if (parseInt(numericFee) > 1000000000) {
            e.target.value = formatRupiah("1000000000");
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const jobdesk = document.querySelectorAll('input[name="jobdesk[]"]:checked').length;
        const start_date = document.getElementById('start_date').value;
        const end_date = document.getElementById('end_date').value;
        const numericFee = feeInput.value.replace(/[^\d]/g, '');

        // Validate jobdesk selection
        if (jobdesk < 1 || jobdesk > 5) {
            document.getElementById('jobdesk-error').classList.remove('hidden');
            Swal.fire({
                title: 'Perhatian!',
                text: 'Mohon pilih 1-5 jobdesk.',
                icon: 'warning',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            });
            return;
        } else {
            document.getElementById('jobdesk-error').classList.add('hidden');
        }

        if (!start_date || !end_date) {
            Swal.fire({
                title: 'Perhatian!',
                text: 'Mohon lengkapi semua kolom yang wajib diisi.',
                icon: 'warning',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            });
            return;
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
            Swal.fire({
                title: 'Berhasil!',
                text: 'Perencanaan berhasil diperbarui.',
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            }).then(() => {
                form.submit();
            });
        }
    });
</script>
@endsection
