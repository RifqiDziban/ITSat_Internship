@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Upload Laporan Magang</h2>

    @if(isset($message))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ $message }}</p>
            </div>
            <a href="{{ route('user-perencanaan') }}" class="inline-block mt-2 text-red-600 hover:text-gray-900">
                Buat Perencanaan Sekarang
            </a>
        </div>
    @else
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <form id="uploadForm" action="{{ route('user-upload-karya.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label for="judul" class="block text-base font-medium text-gray-700">Judul Laporan</label>
                    <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm py-3 px-4 text-base @error('judul') @enderror"
                        id="judul" name="judul" value="{{ old('judul') }}" required>
                    @error('judul')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="deskripsi" class="block text-base font-medium text-gray-700">Deskripsi</label>
                    <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm py-3 px-4 text-base @error('deskripsi') @enderror"
                        id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="file" class="block text-base font-medium text-gray-700">File Laporan <small><i>(PDF, ZIP, RAR, JPG, JPEG)</i></small></label>
                    <input type="file" class="mt-1 block w-full text-base text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-md file:border-0 file:text-base file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 @error('file') @enderror"
                        id="file" name="file" required>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-[#B6252A] hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2">
                        Upload
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Laporan Magang</h2>
            <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">File</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Ukuran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Tanggal Upload</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="karyaTableBody">
                        @forelse($karyas as $karya)
                            <tr id="karya-row-{{ $karya->id }}" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900" style="white-space: pre-line;">{{ $karya->judul }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500" style="white-space: pre-line;">{{ $karya->deskripsi }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $karya->file_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($karya->file_size / 1024, 2) }} KB</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $karya->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center space-x-2">
                                    <button onclick="confirmDelete({{ $karya->id }})"
                                            class="text-red-600 hover:text-red-800"
                                            title="Hapus">
                                        Hapus</i>
                                    </button>
                                </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada laporan yang diupload</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Global functions
window.confirmDelete = function(karyaId) {
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteKarya(karyaId);
        }
    });
}

function deleteKarya(karyaId) {
    $.ajax({
        url: "{{ route('user-delete-karya', '') }}"/ + karyaId,
        type: 'DELETE',
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                // Remove the deleted row
                $('#karya-row-' + karyaId).remove();

                // Check if table is empty
                if ($('#karyaTableBody tr').length === 0 ||
                    $('#karyaTableBody tr').hasClass('no-data')) {
                    $('#karyaTableBody').html(
                        '<tr class="no-data"><td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada laporan yang diupload</td></tr>'
                    );
                }
            });
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: xhr.responseJSON.message || 'Terjadi kesalahan saat menghapus karya'
            });
        }
    });
}

$(document).ready(function() {
    // Setup CSRF token untuk semua request AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#uploadForm').on('submit', function(e) {
        e.preventDefault();

        let fileInput = document.getElementById('file');
        let file = fileInput.files[0];
        const MAX_FILE_SIZE = 15 * 1024 * 1024; // 15 MB in bytes
        const ALLOWED_EXTENSIONS = ['pdf', 'zip', 'rar', 'jpg', 'jpeg'];

        // Validasi ukuran file
        if (file && file.size > MAX_FILE_SIZE) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...', 
                text: 'Ukuran file terlalu besar! Maksimal 15 MB.',
                confirmButtonText: 'Oke'
            });
            return;
        }

        // Validasi ekstensi file
        if (file) {
            let fileName = file.name;
            let fileExtension = fileName.split('.').pop().toLowerCase();
            if (!ALLOWED_EXTENSIONS.includes(fileExtension)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...', 
                    text: 'Ekstensi file tidak diizinkan! Hanya PDF, ZIP, RAR, JPG, JPEG yang diizinkan.',
                    confirmButtonText: 'Oke'
                });
                return;
            }
        }
        
        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'File berhasil diupload',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';

                for (let key in errors) {
                    errorMessage += errors[key][0] + '\n';
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: errorMessage
                });
            }
        });
    });
});
</script>
@endsection
