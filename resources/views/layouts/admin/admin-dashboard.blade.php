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
                        </div>
                        <div class="p-3 rounded-lg bg-[#B6252A]/10 text-[#B6252A]">
                            <i class="fas fa-users text-xl"></i>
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
                        </div>
                        <div class="p-3 rounded-lg bg-[#B6252A]/10 text-[#B6252A]">
                            <i class="fas fa-tasks text-xl"></i>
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
                        </div>
                        <div class="p-3 rounded-lg bg-[#B6252A]/10 text-[#B6252A]">
                            <i class="fas fa-user-check text-xl"></i>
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
                            <span class="text-sm font-medium text-gray-500">Total Log Kegiatan</span>
                            <span class="text-2xl font-bold mt-1 text-gray-800">{{ $totalJurnal ?? 0 }}</span>
                        </div>
                        <div class="p-3 rounded-lg bg-[#B6252A]/10 text-[#B6252A]">
                            <i class="fas fa-book text-xl"></i>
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
                                    <select id="jobdeskFilter" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                                        <option value="">Semua Jobdesk</option>
                                        <option value="it_support">IT Support</option>
                                        <option value="it_operation">IT Operation</option>
                                        <option value="full_stack_developer">Full Stack Developer</option>
                                        <option value="web_developer">Web Developer</option>
                                        <option value="mobile_developer">Mobile Developer</option>
                                        <option value="data_science">Data Science</option>
                                        <option value="data_analyst">Data Analyst</option>
                                        <option value="system_analyst">System Analyst</option>
                                        <option value="ui_ux">UI/UX</option>
                                        <option value="it_enterprise">IT Enterprise</option>
                                        <option value="it_governance">IT Governance</option>
                                    </select>
                                </div>
                                <button id="applyFilter" class="w-full bg-[#B6252A] text-white px-4 py-2 rounded-md hover:bg-gray-900 transition-colors text-sm">
                                    Filter
                                </button>
                                <button id="resetFilter" class="w-full bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition-colors text-sm">
                                    Kembali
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
                <div class="overflow-y-auto" style="max-height: 500px;">
                    <table class="min-w-full table-auto">
                        <thead class="sticky top-0 bg-gray-50">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jobdesc</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                            </tr>
                        </thead>
                        <tbody id="activitiesTableBody" class="bg-white divide-y divide-gray-200">
                            @if(isset($recentActivities) && $recentActivities->count() > 0)
                            @foreach($recentActivities as $activity)
                            <tr class="hover:bg-gray-50" data-jobdesk="{{ strtolower(str_replace([' ', '/'], ['_', '_'], $activity->title)) }}">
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
        </div>
    </div>

    <!-- Modal User Profile -->
    <div id="userProfileModal" class="fixed inset-0 hidden overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-3/4 lg:w-2/3 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Detail Profil Mahasiswa</h3>
                    <button onclick="closeUserProfile()" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mt-2 max-h-[calc(100vh-200px)] overflow-y-auto">
                    <!-- Information Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Nama Lengkap</span>
                                <p id="modalName" class="text-gray-800 break-words"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Email</span>
                                <p id="modalEmail" class="text-gray-800 break-all"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Asal Kampus</span>
                                <p id="modalKampus" class="text-gray-800 break-words"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Jurusan</span>
                                <p id="modalJurusan" class="text-gray-800 break-words"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Semester</span>
                                <p id="modalSemester" class="text-gray-800"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Lama Magang</span>
                                <p id="modalLamaMagang" class="text-gray-800"></p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Tempat Lahir</span>
                                <p id="modalTempatLahir" class="text-gray-800 break-words"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Tanggal Lahir</span>
                                <p id="modalTanggalLahir" class="text-gray-800"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Jenis Kelamin</span>
                                <p id="modalGender" class="text-gray-800"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">No Handphone</span>
                                <p id="modalPhone" class="text-gray-800"></p>
                            </div>
                            <div class="p-2">
                                <span class="text-sm text-gray-500 block mb-1">Alamat</span>
                                <p id="modalAddress" class="text-gray-800 break-words whitespace-pre-line"></p>
                            </div>
                        </div>
                    </div>

                    <!-- KTP Section -->
                    <div id="ktpSection" class="mt-4 pt-4 border-t border-gray-200 hidden">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <a id="ktpDownload" href="#" download class="ml-2 text-red-600 hover:underline">
                                Unduh KTP
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Toggle Filter Dropdown
        $('#filterButton').click(function() {
            $('#filterDropdown').toggleClass('hidden');
        });

        // Close Filter Dropdown when clicking outside
        $(document).click(function(event) {
            if (!$(event.target).closest('#filterButton, #filterDropdown').length) {
                $('#filterDropdown').addClass('hidden');
            }
        });

        // Debounce timer variable
        let searchTimer;

        // Combined search and filter function
        function applyCombinedFilters() {
            const searchValue = $('#searchInput').val().toLowerCase();
            const selectedJobdesk = $('#jobdeskFilter').val().toLowerCase();
            const rows = $('#activitiesTableBody tr');

            rows.each(function() {
                if ($(this).find('td[colspan="4"]').length) return; // Skip the "no data" row

                const name = $(this).find('td:nth-child(1) .text-sm.font-medium').text().toLowerCase();
                const email = $(this).find('td:nth-child(1) .text-xs.sm\\:text-sm.text-gray-500').text().toLowerCase();
                const jobdesk = $(this).find('td:nth-child(2) .text-sm').text().toLowerCase();
                const rowJobdesk = $(this).attr('data-jobdesk')?.toLowerCase() || '';

                const matchesSearch = name.includes(searchValue) || email.includes(searchValue) || jobdesk.includes(searchValue);
                const matchesFilter = selectedJobdesk === '' || rowJobdesk.includes(selectedJobdesk);

                $(this).toggle(matchesSearch && matchesFilter);
            });

            // Check if any rows are visible
            const visibleRows = rows.filter(function() {
                return $(this).css('display') !== 'none';
            });
            const noDataRow = $('#activitiesTableBody tr td[colspan="4"]').parent();
            
            if (visibleRows.length === 0 && noDataRow.length) {
                noDataRow.show();
            } else if (noDataRow.length) {
                noDataRow.hide();
            }
        }

        // Search functionality with debounce
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applyCombinedFilters, 300);
        });

        // Filter functionality
        $('#applyFilter').click(function() {
            applyCombinedFilters();
            $('#filterDropdown').addClass('hidden');
        });

        // Reset filters
        $('#resetFilter').click(function() {
            $('#jobdeskFilter').val('');
            $('#searchInput').val('');
            applyCombinedFilters();
            $('#filterDropdown').addClass('hidden');
        });

        // Initialize the table with all rows visible
        applyCombinedFilters();
    });

    function showUserProfile(userId) {
        // Show modal
        $('#userProfileModal').removeClass('hidden');

        // Set placeholder while loading
        $('#userProfileModal p, #userProfileModal h4').text('Memuat...');

        $.ajax({
            url: `/dashboard/profile/${userId}`,
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function(response) {
                if (!response.success) {
                    throw new Error(response.message || 'Gagal memuat data profil');
                }

                const user = response.data.user;
                const profile = response.data.profile;

                $('#modalName').text(user.name);
                $('#modalEmail').text(user.email);

                // Set profile data
                $('#modalKampus').text(profile.asal_kampus);
                $('#modalJurusan').text(profile.jurusan);
                $('#modalSemester').text(profile.semester);
                $('#modalPhone').text(profile.no_handphone);
                $('#modalTempatLahir').text(profile.tempat_lahir);
                $('#modalLamaMagang').text(profile.lama_magang);
                $('#modalTanggalLahir').text(profile.tanggal_lahir);
                $('#modalAddress').text(profile.alamat);
                $('#modalGender').text(profile.gender);

                // Handle KTP
                const ktpSection = $('#ktpSection');
                const ktpDownload = $('#ktpDownload');
                if (profile.ktp_path) {
                    ktpSection.removeClass('hidden');
                    ktpDownload.attr('href', profile.ktp_path);
                } else {
                    ktpSection.addClass('hidden');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#modalName').text('Error');
                $('#modalEmail').text(error.message || 'Terjadi kesalahan saat memuat data');

                $('#userProfileModal p:not(#modalEmail)').text('-');
                $('#ktpSection').addClass('hidden');
            }
        });
    }

    function closeUserProfile() {
        $('#userProfileModal').addClass('hidden');
    }
</script>
@endsection
