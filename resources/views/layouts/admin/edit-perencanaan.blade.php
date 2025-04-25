@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-2xl font-semibold mb-6">Edit Perencanaan Magang</h2>
        <form id="formEditPerencanaan" data-url="{{ route('admin.perencanaan.update', $perencanaan->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-2">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
                <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ $perencanaan->user->name }}" disabled>
            </div>

            <div class="mb-2 py-2">
                <label for="jobdesc" class="block text-sm font-medium text-gray-700">Jobdesk</label>
                <input type="text" id="jobdesc" name="jobdesc" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ $perencanaan->jobdesk }}" disabled>
            </div>

            <div class="mb-2 py-2">
                <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
                <input type="text" id="fee" name="fee" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3"
                value="{{ $perencanaan->fee ? number_format($perencanaan->fee, 0, ',', '.') : '' }}">
            </div>

            <div class="flex gap-4 col-span-2 py-2">
                <div class="w-1/2">
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->tanggal_mulai }}">
                </div>
                <div class="w-1/2">
                    <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ $perencanaan->tanggal_akhir }}">
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <a href="{{ route('daftar-perencanaan') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">Batal</a>
                <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                    Simpan
                </button>
            </div>
        </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const feeInput = document.getElementById('fee');
        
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
    
    // Format saat user mengetik
    feeInput.addEventListener('input', function (e) {
        e.target.value = formatRupiah(e.target.value);
    });
    
    // Submit form dengan AJAX
    document.getElementById('formEditPerencanaan').addEventListener('submit', function (e) {
        e.preventDefault();
        
        // Bersihkan nilai fee
        const cleanedFee = feeInput.value.replace(/[^\d]/g, '');
        feeInput.value = cleanedFee;
        
        const form = e.target;
        const url = form.getAttribute('data-url');
        const formData = new FormData(form);
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-HTTP-Method-Override': 'PUT'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal menyimpan perubahan');
            return response.json();
        })
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#1D4ED8'
            }).then(() => {
                window.location.href = "{{ route('daftar-perencanaan') }}";
            });
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: error.message,
                confirmButtonColor: '#DC2626'
            });
        });
    });
    </script>
</div>
@endsection
