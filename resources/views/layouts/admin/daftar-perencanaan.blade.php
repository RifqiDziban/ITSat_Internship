{{-- resources/views/layouts/admin/daftar-perencanaan.blade.php --}}
@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Perencanaan</h2>
                    <p class="text-gray-500 mt-1">Kelola Perencanaan Mahasiswa Magang.</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jobdesk
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Fee
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Periode Magang
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($perencanaans as $perencanaan)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full object-cover"
                                        src="{{ $perencanaan->user->profile && $perencanaan->user->profile->photo_profile ? asset('storage/' . $perencanaan->user->profile->photo_profile) : 'https://via.placeholder.com/100' }}"
                                        alt="Foto {{ $perencanaan->user->name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $perencanaan->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $perencanaan->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900">{{ $perencanaan->jobdesk }}</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900">
                                {{ $perencanaan->fee ? 'Rp ' . number_format($perencanaan->fee, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900">
                                <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                    <span class="inline-flex items-center justify-center bg-blue-600 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                        {{ \Carbon\Carbon::parse($perencanaan->tanggal_mulai)->format('d-m-Y') }}
                                    </span>
                                    <span class="text-sm">s.d</span>
                                    <span class="inline-flex items-center justify-center bg-emerald-400 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                        {{ \Carbon\Carbon::parse($perencanaan->tanggal_akhir)->format('d-m-Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-medium">
                                <a href="{{ route('edit-perencanaan', $perencanaan->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <button type="button"
                                    class="text-red-600 hover:text-red-900 btn-delete"
                                    data-id="{{ $perencanaan->id }}"
                                    data-url="{{ route('admin.perencanaan.destroy', $perencanaan->id) }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('.btn-delete').click(function () {
                const id = $(this).data('id');
                const url = $(this).data('url');
    
                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: 'Data perencanaan ini akan dihapus secara permanen!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function (response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message || 'Data berhasil dihapus!',
                                    confirmButtonColor: '#1D4ED8'
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Terjadi kesalahan saat menghapus data.',
                                    confirmButtonColor: '#DC2626'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
</div>
@endsection
