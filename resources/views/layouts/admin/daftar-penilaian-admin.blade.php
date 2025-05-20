@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-4 sm:py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header Section -->
        <div class="p-4 sm:p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="bg-white p-3 rounded-full shadow-md">
                        <i class="fas fa-star text-4xl text-blue-600"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl sm:text-2xl font-bold text-gray-800">Penilaian</h2>
                        <p class="text-sm sm:text-base text-gray-600 mt-1">Kelola Penilaian Magang</p>
                    </div>
                </div>
                <div class="w-full sm:w-auto">
                    <!-- Search input moved to the filter section -->
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="p-4 sm:p-6 bg-white">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" id="searchInput" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg w-full" placeholder="Cari intern...">
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <select id="periodeFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                        <option value="">Semua Periode</option>
                        @foreach($perencanaans->unique('tanggal_mulai') as $perencanaan)
                            <option value="{{ $perencanaan->tanggal_mulai }}">{{ $perencanaan->tanggal_mulai }} - {{ $perencanaan->tanggal_akhir }}</option>
                        @endforeach
                    </select>
                    <select id="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                        <option value="">Semua Status</option>
                        <option value="completed">Selesai</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="overflow-x-auto">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Periode
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Detail
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="tableBody">
                            @foreach($perencanaans as $perencanaan)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full object-cover"
                                        src="{{ $perencanaan->user->profile && $perencanaan->user->profile->photo_profile ? asset('storage/' . $perencanaan->user->profile->photo_profile) : 'https://via.placeholder.com/100' }}"
                                        alt="Foto {{ $perencanaan->user->name }}">
                                    </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $perencanaan->user->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $perencanaan->user->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                    <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                        <span class="inline-flex items-center justify-center bg-blue-600 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                            {{ $perencanaan->tanggal_mulai }}
                                        </span>
                                        <span class="text-sm">s.d</span>
                                        <span class="inline-flex items-center justify-center bg-emerald-400 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                            {{ $perencanaan->tanggal_akhir }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    @if($perencanaan->penilaian)
                                        @if($perencanaan->penilaian->status == 'completed')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        @endif
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                                    <a href="#" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye mr-1"></i>
                                        Lihat
                                    </a>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex justify-center space-x-2">
                                        @if(!$perencanaan->penilaian || $perencanaan->penilaian->status == 'pending')
                                        <a href="{{ route('admin.penilaian.create', $perencanaan->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2 transition-all duration-300 hover:shadow-md">
                                            + Penilaian
                                        </a>
                                        @else
                                        <span class="text-green-600">Sudah dinilai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $perencanaans->links() }}
        </div>
    </div>
</div>

<script>
    // Simple filtering functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const periodeFilter = document.getElementById('periodeFilter');
        const statusFilter = document.getElementById('statusFilter');
        const tableBody = document.getElementById('tableBody');
        const rows = tableBody.getElementsByTagName('tr');

        function filterTable() {
            const searchValue = searchInput.value.toLowerCase();
            const periodeValue = periodeFilter.value;
            const statusValue = statusFilter.value;

            for (let row of rows) {
                const name = row.querySelector('.text-gray-900').textContent.toLowerCase();
                const email = row.querySelector('.text-gray-500').textContent.toLowerCase();
                const periode = row.querySelector('.bg-blue-600').textContent;
                const status = row.querySelector('.inline-flex').textContent.toLowerCase();

                const nameMatch = name.includes(searchValue) || email.includes(searchValue);
                const periodeMatch = periodeValue === '' || periode.includes(periodeValue);
                const statusMatch = statusValue === '' ||
                    (statusValue === 'completed' && status.includes('selesai')) ||
                    (statusValue === 'pending' && status.includes('pending'));

                if (nameMatch && periodeMatch && statusMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        searchInput.addEventListener('input', filterTable);
        periodeFilter.addEventListener('change', filterTable);
        statusFilter.addEventListener('change', filterTable);
    });
</script>
@endsection
