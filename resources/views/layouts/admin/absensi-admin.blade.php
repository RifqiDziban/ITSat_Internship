@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
        <a href="{{ route('data-absen-admin') }}">
            <button class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                Kembali
            </button>
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-start">No</th>
                    <th class="py-3 px-6 text-start">Nama</th>
                    <th class="py-3 px-6 text-start">Tanggal</th>
                    <th class="py-3 px-6 text-start">Jam Masuk</th>
                    <th class="py-3 px-6 text-start">Jam Keluar</th>
                    <th class="py-3 px-6 text-center">Keterangan</th>
                    <th class="py-3 px-6 text-start">Catatan</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($absensis as $absensi)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 text-start">{{ $absensi->user->name }}</td>
                    <td class="py-3 px-6 text-start">{{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}</td>
                    <td class="py-3 px-6 text-start">{{ $absensi->jam_masuk }}</td>
                    <td class="py-3 px-6 text-start">{{ $absensi->jam_keluar }}</td>
                    <td class="py-3 px-6 text-center">{{ $absensi->keterangan }}</td>
                    <td class="py-3 px-6 text-start">{{ $absensi->catatan }}</td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('edit-absensi-admin', $absensi->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form id="delete-form-{{ $absensi->id }}" action="{{ route('delete-absensi-admin', ['id' => $absensi->id, 'userId' => $absensi->user_id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="w-4 ml-2 transform hover:text-red-500 hover:scale-110" title="Delete" onclick="confirmDelete({{ $absensi->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Oke',
        });
    @endif

    function confirmDelete(absensiId) {
        Swal.fire({
            title: 'Yakin ingin menghapus data ini?',
            text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + absensiId).submit();
            }
        });
    }
</script>
@endsection
