@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800">Data Log Kegiatan, {{ $user->name }}</h2>
                <div class="flex items-center gap-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin-download-rekap-jurnal', $user->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-300 text-sm sm:text-base shadow-sm">
                            <i class="fas fa-download mr-2"></i>
                            Unduh Rekap
                        </a>
                    </div>
                    <a href="{{ route('admin-daftar-jurnal-kegiatan') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Pekan Ke</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"> Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($jurnals as $jurnal)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $jurnal['bulan'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $jurnal['pekan_ke'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($jurnal['tanggal_mulai'])->format('d-M-Y') }} s.d.
                                {{ \Carbon\Carbon::parse($jurnal['tanggal_akhir'])->format('d-M-Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-left text-sm text-gray-900">
                                @if (!empty($jurnal['task']))
                                    <a href="{{ route('admin-detail-jurnal-kegiatan', $jurnal['jurnal_id']) }}" class="text-red-600 hover:text-red-900">View</a>
                                @else
                                    <span class="text-gray-500">View</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-medium">
                                @if($jurnal['jurnal_id'])
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('admin-edit-jurnal-kegiatan', $jurnal['jurnal_id']) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form action="{{ route('admin-delete-jurnal-kegiatan', $jurnal['jurnal_id']) }}" method="POST" class="inline" id="delete-form-{{ $jurnal['jurnal_id'] }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="text-red-600 hover:text-red-900" onclick="confirmDelete({{ $jurnal['jurnal_id'] }})">Delete</button>
                                    </form>
                                </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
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
                // Kirim request delete dengan Ajax
                $.ajax({
                    url: `/admin/jurnal-kegiatan/delete/${id}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message || 'Log Kegiatan berhasil dihapus',
                                icon: 'success',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message || 'Gagal menghapus Log Kegiatan',
                                icon: 'error',
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan sistem';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    @endif
</script>
@endsection
