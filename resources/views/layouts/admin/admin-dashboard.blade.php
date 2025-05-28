@extends('components.admin-layout')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">Dashboard Admin</h1>
        <p class="text-gray-600 mt-1">Welcome back, <span class="font-medium text-[#B6252A]">{{ Auth::user()->name }}</span>!</p>
    </div>

    <!-- Statistik Cards with Progress Indicators -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users Card -->
        <a href="{{ route('admin-daftar-user') }}" class="group transform hover:scale-[1.02] transition-all duration-300">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 h-full">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-500">Total Users</span>
                            <span class="text-2xl font-bold mt-1 text-gray-800">{{ $totalUsers ?? 0 }}</span>
                            <span class="text-xs mt-2 flex items-center text-blue-600">
                            </span>
                        </div>
                        <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>

        <!-- Total Perencanaan Card -->
        <a href="{{ route('admin-daftar-perencanaan') }}" class="group transform hover:scale-[1.02] transition-all duration-300">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 h-full">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-500">Total Perencanaan</span>
                            <span class="text-2xl font-bold mt-1 text-gray-800">{{ $totalPerencanaan ?? 0 }}</span>
                            <span class="text-xs mt-2 flex items-center text-green-600">
                            </span>
                        </div>
                        <div class="p-3 rounded-lg bg-green-50 text-green-600">
                            <i class="fas fa-tasks text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>

        <!-- Total Absensi Card -->
        <a href="{{ route('admin-daftar-absensi') }}" class="group transform hover:scale-[1.02] transition-all duration-300">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 h-full">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-500">Total Absensi</span>
                            <span class="text-2xl font-bold mt-1 text-gray-800">{{ $totalAbsensi ?? 0 }}</span>
                            <span class="text-xs mt-2 flex items-center text-yellow-600">
                            </span>
                        </div>
                        <div class="p-3 rounded-lg bg-yellow-50 text-yellow-600">
                            <i class="fas fa-user-check text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        
        <!-- Total Jurnal Card -->
        <a href="{{ route('admin-daftar-jurnal-kegiatan') }}" class="group transform hover:scale-[1.02] transition-all duration-300">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 h-full">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-500">Total Jurnal Kegiatan</span>
                            <span class="text-2xl font-bold mt-1 text-gray-800">{{ $totalJurnal ?? 0 }}</span>
                            <span class="text-xs mt-2 flex items-center text-purple-600">
                            </span>
                        </div>
                        <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                            <i class="fas fa-book text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Recent Activities -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
            <h2 class="text-xl font-semibold text-gray-800">Informasi Mahasiswa</h2>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
                <!-- Filter Dropdown -->
                <div class="relative w-full sm:w-auto">
                    <button id="filterButton" class="w-full sm:w-auto px-4 py-2 bg-[#B6252A] text-white rounded-md hover:bg-gray-900 transition-colors flex items-center justify-center">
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
                                <button class="w-full bg-[#B6252A] text-white px-4 py-2 rounded-md hover:bg-gray-900 transition-colors text-sm">
                                    Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Search -->
                <div class="relative w-full sm:w-auto">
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
        
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jobdesc</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                            <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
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
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-xs sm:text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($activity->tanggal_mulai)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($activity->tanggal_akhir)->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                                    <button onclick="showUserProfile({{ $activity->user_id }})" class="text-red-600 hover:text-red-900 text-sm">
                                        <i class="fas fa-eye mr-1"></i> View
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="4" class="px-4 sm:px-6 py-4 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <i class="fas fa-clipboard-list text-3xl sm:text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-sm sm:text-base">Tidak ada data</p>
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
            <div class="mt-6 border-t border-gray-200 pt-4">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0">
                    <div class="text-sm text-gray-500">
                        Menampilkan {{ $recentActivities->firstItem() ?? 0 }} - {{ $recentActivities->lastItem() ?? 0 }} dari {{ $recentActivities->total() ?? 0 }} data
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $recentActivities->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Modal User Profile -->
    <div id="userProfileModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-3/4 lg:w-2/3 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Detail Profil Mahasiswa</h3>
                    <button onclick="closeUserProfile()" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mt-2">
                    <!-- Profile Image Section -->
                    <div class="bg-gray-200 p-8">
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            <div class="relative group">
                                <img id="modalProfileImage" src="" alt="Profile Photo"
                                class="w-32 h-32 sm:w-40 sm:h-40 rounded-full object-cover border-4 border-white shadow-lg">
                            </div>
                        </div>
                    </div>

                    <!-- Form Fields Section -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Personal Information -->
                            <div class="space-y-6">
                                <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Pribadi</h2>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                                    <p id="modalName" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                                    <p id="modalEmail" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Asal Kampus</label>
                                    <p id="modalKampus" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>

                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Jurusan</label>
                                    <p id="modalJurusan" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Semester</label>
                                    <p id="modalSemester" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">No Handphone</label>
                                    <p id="modalPhone" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="space-y-6">
                                <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Tambahan</h2>

                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Tempat Lahir</label>
                                    <p id="modalTempatLahir" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Tanggal Lahir</label>
                                    <p id="modalTanggalLahir" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                                    <p id="modalAddress" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-gray-700 font-medium mb-2">Jenis Kelamin</label>
                                    <p id="modalGender" class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-gray-50"></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- KTP Section -->
                        <div id="ktpSection" class="mt-8 bg-gray-50 p-6 rounded-xl hidden">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">KTP</h2>
                            <div class="flex items-center">
                                <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <div class="ml-2">
                                    <a id="ktpLink" href="#" target="_blank" class="text-blue-600 hover:underline">
                                        Lihat KTP
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        function showUserProfile(userId) {
        // Show loading state
        const modal = document.getElementById('userProfileModal');
        modal.classList.remove('hidden');

        // Set placeholder while loading
        document.getElementById('modalProfileImage').src = 'https://via.placeholder.com/150';
        document.querySelectorAll('#userProfileModal p').forEach(el => {
            el.textContent = 'Memuat...';
        });

        // Show loading spinner
        const swalInstance = Swal.fire({
            title: 'Memuat data...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(`/dashboard/profile/${userId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            swalInstance.close();

            console.log('Profile data:', data); // Debug log

            if (!data.success) {
                throw new Error(data.message || 'Gagal memuat data profil');
            }

            // Set data ke modal
            const user = data.data.user;
            const profile = data.data.profile;

            document.getElementById('modalProfileImage').src = user.photo_profile;
            document.getElementById('modalName').textContent = user.name;
            document.getElementById('modalEmail').textContent = user.email;

            // Set profile data
            document.getElementById('modalKampus').textContent = profile.asal_kampus;
            document.getElementById('modalJurusan').textContent = profile.jurusan;
            document.getElementById('modalSemester').textContent = profile.semester;
            document.getElementById('modalPhone').textContent = profile.no_handphone;
            document.getElementById('modalTempatLahir').textContent = profile.tempat_lahir;
            document.getElementById('modalTanggalLahir').textContent = profile.tanggal_lahir;
            document.getElementById('modalAddress').textContent = profile.alamat;
            document.getElementById('modalGender').textContent = profile.gender;

            // Handle KTP
            const ktpSection = document.getElementById('ktpSection');
            const ktpLink = document.getElementById('ktpLink');
            if (profile.ktp_path) {
                ktpSection.classList.remove('hidden');
                ktpLink.href = profile.ktp_path;
            } else {
                ktpSection.classList.add('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            swalInstance.close();

            // Tampilkan error di modal
            document.getElementById('modalName').textContent = 'Error';
            document.getElementById('modalEmail').textContent = error.message;

            // Set default untuk field lainnya
            document.querySelectorAll('#userProfileModal p:not(#modalName):not(#modalEmail)').forEach(el => {
                el.textContent = '-';
            });

            Swal.fire({
                title: 'Error!',
                text: error.message,
                icon: 'error'
            });
        });
    }

        function closeUserProfile() {
            document.getElementById('userProfileModal').classList.add('hidden');
        }

        // Search functionality
        document.querySelector('input[type="text"]').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                // Implement search functionality here
                console.log('Search for:', this.value);
            }
        });
    </script>
</div>
@endsection
