@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Perencanaan</h2>
                    <p class="text-gray-500 mt-1">Monitoring dan Kelola Perencanaan Kegiatan Magang Mahasiswa</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="relative">
                        <input type="text"
                            placeholder="Cari Mahasiswa"
                            class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none"
                            id="searchInput">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">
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

                <tbody id="perencanaanTableBody" class="bg-white divide-y divide-gray-200">
                    @foreach ($perencanaans as $perencanaan)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $loop->iteration }}</td>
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
                                <a href="{{ route('admin-edit-perencanaan', $perencanaan->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.perencanaan.destroy', $perencanaan->id) }}" method="POST" class="inline" id="delete-form-{{ $perencanaan->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900" onclick="confirmDelete({{ $perencanaan->id }})">Delete</button>
                                </form>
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
            text: 'Data ini akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // Fungsi pencarian
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#perencanaanTableBody tr');

        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(2) .text-sm.font-medium').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(2) .text-sm.text-gray-500').textContent.toLowerCase();
            const jobdesk = row.querySelector('td:nth-child(3)').textContent.toLowerCase();

            if (name.includes(searchValue) ||
                email.includes(searchValue) ||
                jobdesk.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
