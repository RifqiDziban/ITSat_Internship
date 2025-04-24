@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Tanggal</th>
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Jam Masuk</th>
                    <th class="py-3 px-6 text-left">Jam Keluar</th>
                    <th class="py-3 px-6 text-left">Keterangan</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($absensis as $absensi)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left">{{ $absensi->tanggal }}</td>
                    <td class="py-3 px-6 text-left">{{ $absensi->user->name }}</td>
                    <td class="py-3 px-6 text-left">{{ $absensi->jam_masuk }}</td>
                    <td class="py-3 px-6 text-left">{{ $absensi->jam_keluar }}</td>
                    <td class="py-3 px-6 text-left">{{ $absensi->keterangan }}</td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('edit-absensi-admin', $absensi->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button
                                type="button"
                                data-id="{{ $absensi->id }}"
                                data-user="{{ $absensi->user_id }}"
                                class="btn-delete w-4 ml-2 transform hover:text-red-500 hover:scale-110"
                                title="Delete"
                            >
                                <i class="fas fa-trash"></i>
                            </button>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex pt-3 justify-end">
        <a href="{{ route('data-absen-admin') }}">
            <button class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                Kembali
            </button>
        </a>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                const absensiId = this.getAttribute('data-id');
                const userId = this.getAttribute('data-user');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/admin/absensi/${absensiId}/delete/${userId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            Swal.fire('Berhasil!', data.message || 'Absensi berhasil dihapus.', 'success')
                                .then(() => location.reload());
                        })
                        .catch(error => {
                            Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus.', 'error');
                        });
                    }
                });
            });
        });
    });
</script>
</div>
@endsection
