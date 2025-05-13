@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Dashboard User
        </h1>
        <p class="text-gray-600">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('perencanaan-user') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Lihat Perencanaan</p>
                </div>
            </div>
        </a>

        <a href="{{ route('add-absensi-user') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Tambah Absensi</p>
                    <p class="text-gray-500 text-sm">Catat kehadiran hari ini</p>
                </div>
            </div>
        </a>

        <a href="{{ route('jurnal-user.create', ['id' => Auth::id(), 'pekan' => date('W')]) }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Tambah Jurnal</p>
                    <p class="text-gray-500 text-sm">Catat kegiatan minggu ini</p>
                </div>
            </div>
        </a>

        <a href="{{ route('profile-user') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-800 font-semibold">Edit Profile</p>
                    <p class="text-gray-500 text-sm">Update informasi pribadi</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Statistik Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Absensi Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Statistik Absensi Bulanan</h2>
            <canvas id="absensiChart" height="300"></canvas>
        </div>

        <!-- Jurnal Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Statistik Jurnal Kegiatan</h2>
            <canvas id="jurnalChart" height="300"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Absensi Chart - Statistik Bulanan
const absensiCtx = document.getElementById('absensiChart').getContext('2d');
new Chart(absensiCtx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Hadir',
            data: [20, 18, 22, 19, 21, 20, 22, 21, 19, 20, 21, 22],
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgb(59, 130, 246)',
            borderWidth: 1
        }, {
            label: 'Izin',
            data: [1, 2, 0, 1, 0, 1, 0, 1, 2, 1, 0, 1],
            backgroundColor: 'rgba(245, 158, 11, 0.5)',
            borderColor: 'rgb(245, 158, 11)',
            borderWidth: 1
        }, {
            label: 'Sakit',
            data: [0, 1, 0, 0, 1, 0, 0, 0, 1, 0, 1, 0],
            backgroundColor: 'rgba(239, 68, 68, 0.5)',
            borderColor: 'rgb(239, 68, 68)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Statistik Absensi Tahun 2024'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Jumlah Hari'
                }
            }
        }
    }
});

// Jurnal Chart - Statistik Mingguan
const jurnalCtx = document.getElementById('jurnalChart').getContext('2d');
new Chart(jurnalCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pekan 1', 'Pekan 2', 'Pekan 3', 'Pekan 4'],
        datasets: [{
            data: [5, 7, 6, 8],
            backgroundColor: [
                'rgba(16, 185, 129, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(139, 92, 246, 0.8)'
            ],
            borderColor: [
                'rgb(16, 185, 129)',
                'rgb(59, 130, 246)',
                'rgb(245, 158, 11)',
                'rgb(139, 92, 246)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'right',
            },
            title: {
                display: true,
                text: 'Jurnal Kegiatan Bulan Ini'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `Pekan ${context.label}: ${context.raw} Kegiatan`;
                    }
                }
            }
        }
    }
});
</script>
@endsection