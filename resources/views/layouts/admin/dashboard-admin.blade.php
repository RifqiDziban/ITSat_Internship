@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
        <p class="text-gray-600">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <a href="{{ route('data-user') }}" class="transform hover:scale-105 transition-all duration-300">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Users</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalUsers ?? 0 }}</p>
                        <p class="text-sm text-blue-100 mt-2">
                            <span class="text-green-300">
                                <i class="fas fa-arrow-up"></i> 12%
                            </span>
                            dari bulan lalu
                        </p>
                    </div>
                    <div class="p-3 bg-blue-400 bg-opacity-30 rounded-full">
                        <i class="fas fa-users text-3xl"></i>
                    </div>
                </div>
            </div>
        </a>

        <!-- Total Perencanaan -->
        <a href="{{ route('daftar-perencanaan') }}" class="transform hover:scale-105 transition-all duration-300">
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-green-100">Total Perencanaan</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalPerencanaan ?? 0 }}</p>
                        <p class="text-sm text-green-100 mt-2">
                            <span class="text-green-300">
                                <i class="fas fa-arrow-up"></i> 8%
                            </span>
                            dari bulan lalu
                        </p>
                    </div>
                    <div class="p-3 bg-green-400 bg-opacity-30 rounded-full">
                        <i class="fas fa-tasks text-3xl"></i>
                    </div>
                </div>
            </div>
        </a>

        <!-- Total Absensi -->
        <a href="{{ route('data-absen-admin') }}" class="transform hover:scale-105 transition-all duration-300">
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-yellow-100">Total Absensi</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalAbsensi ?? 0 }}</p>
                        <p class="text-sm text-yellow-100 mt-2">
                            <span class="text-yellow-300">
                                <i class="fas fa-arrow-up"></i> 5%
                            </span>
                            dari bulan lalu
                        </p>
                    </div>
                    <div class="p-3 bg-yellow-400 bg-opacity-30 rounded-full">
                        <i class="fas fa-user-check text-3xl"></i>
                    </div>
                </div>
            </div>
        </a>

        <!-- Total Jurnal -->
        <a href="{{ route('jurnal-admin') }}" class="transform hover:scale-105 transition-all duration-300">
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-purple-100">Total Jurnal</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalJurnal ?? 0 }}</p>
                        <p class="text-sm text-purple-100 mt-2">
                            <span class="text-purple-300">
                                <i class="fas fa-arrow-up"></i> 15%
                            </span>
                            dari bulan lalu
                        </p>
                    </div>
                    <div class="p-3 bg-purple-400 bg-opacity-30 rounded-full">
                        <i class="fas fa-book text-3xl"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Absensi Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Statistik Absensi</h2>
            <canvas id="absensiChart" height="300"></canvas>
        </div>

        <!-- Perencanaan Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Statistik Perencanaan</h2>
            <canvas id="perencanaanChart" height="300"></canvas>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
            <h2 class="text-xl font-semibold text-gray-800">Informasi Intern</h2>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
                <!-- Filter Dropdown -->
                <div class="relative w-full sm:w-auto">
                    <button id="filterButton" class="w-full sm:w-auto px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors flex items-center justify-center">
                        <i class="fas fa-filter mr-2"></i> Filter Jobdesk
                    </button>
                    <div id="filterDropdown" class="hidden absolute right-0 mt-2 w-full sm:w-64 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                        <div class="p-4">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Filter Berdasarkan Jobdesk</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Jobdesk</label>
                                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                                        <option value="">All Jobdesk</option>
                                        <option value="web_development">Web Development</option>
                                        <option value="mobile_development">Mobile Development</option>
                                        <option value="ui_ux_design">UI/UX Design</option>
                                        <option value="data_analysis">Data Analysis</option>
                                    </select>
                                </div>
                                <button class="w-full bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors text-sm">
                                    Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Search -->
                <div class="relative w-full sm:w-auto">
                    <input type="text" placeholder="Cari mahasiswa..." class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jobdesc</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                            <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($recentActivities) && $recentActivities->count() > 0)
                            @foreach($recentActivities as $activity)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 sm:h-10 sm:w-10">
                                            <img class="h-8 w-8 sm:h-10 sm:w-10 rounded-full object-cover" 
                                                 src="{{ $activity->photo_profile ? asset('storage/' . $activity->photo_profile) : 'https://via.placeholder.com/40' }}" 
                                                 alt="{{ $activity->user_name }}">
                                        </div>
                                        <div class="ml-3 sm:ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $activity->user_name }}
                                            </div>
                                            <div class="text-xs sm:text-sm text-gray-500">
                                                {{ $activity->user_email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $activity->title }}</div>
                                    <div class="text-xs sm:text-sm text-gray-500">{{ Str::limit($activity->description, 50) }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-xs sm:text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($activity->tanggal_mulai)->format('d M Y') }} - 
                                        {{ \Carbon\Carbon::parse($activity->tanggal_akhir)->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                                    <button onclick="showUserProfile({{ $activity->user_id }})" class="text-blue-600 hover:text-blue-900 text-sm">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="px-4 sm:px-6 py-4 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <i class="fas fa-clipboard-list text-3xl sm:text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-sm sm:text-base">Tidak ada data jobdesc</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        @if(isset($recentActivities) && $recentActivities->hasPages())
        <div class="mt-4 flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0">
            <div class="text-xs sm:text-sm text-gray-500">
                Menampilkan {{ $recentActivities->firstItem() ?? 0 }} - {{ $recentActivities->lastItem() ?? 0 }} dari {{ $recentActivities->total() ?? 0 }} data
            </div>
            <div class="flex space-x-2">
                {{ $recentActivities->links() }}
            </div>
        </div>
        @endif
    </div>

    <!-- Modal User Profile -->
    <div id="userProfileModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Detail Profil Mahasiswa</h3>
                    <button onclick="closeUserProfile()" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mt-2 px-4 sm:px-7 py-3">
                    <div class="flex justify-center mb-4">
                        <img id="modalProfileImage" src="" alt="Profile Photo" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover">
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <p id="modalName" class="mt-1 text-sm text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p id="modalEmail" class="mt-1 text-sm text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Asal Kampus</label>
                            <p id="modalKampus" class="mt-1 text-sm text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No. Handphone</label>
                            <p id="modalPhone" class="mt-1 text-sm text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat</label>
                            <p id="modalAddress" class="mt-1 text-sm text-gray-900"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Filter Dropdown
        document.getElementById('filterButton').addEventListener('click', function() {
            document.getElementById('filterDropdown').classList.toggle('hidden');
        });

        // Close Filter Dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const filterDropdown = document.getElementById('filterDropdown');
            const filterButton = document.getElementById('filterButton');
            if (!filterButton.contains(event.target) && !filterDropdown.contains(event.target)) {
                filterDropdown.classList.add('hidden');
            }
        });

        // User Profile Modal Functions
        function showUserProfile(userId) {
            // Here you would typically fetch user data via AJAX
            // For now, we'll just show the modal
            document.getElementById('userProfileModal').classList.remove('hidden');
        }

        function closeUserProfile() {
            document.getElementById('userProfileModal').classList.add('hidden');
        }
    </script>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Absensi Chart
const absensiCtx = document.getElementById('absensiChart').getContext('2d');
new Chart(absensiCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Jumlah Absensi',
            data: [12, 19, 3, 5, 2, 3],
            borderColor: 'rgb(59, 130, 246)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        }
    }
});

// Perencanaan Chart
const perencanaanCtx = document.getElementById('perencanaanChart').getContext('2d');
new Chart(perencanaanCtx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Jumlah Perencanaan',
            data: [5, 8, 12, 7, 9, 6],
            backgroundColor: 'rgb(16, 185, 129)',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        }
    }
});
</script>
@endsection