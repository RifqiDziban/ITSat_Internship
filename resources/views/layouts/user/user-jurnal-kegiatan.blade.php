@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            Data Jurnal Kegiatan
        </h1>
        <div class="text-sm text-gray-600">
            Hari Ini: <span id="real-time-clock">{{ now()->setTimezone('Asia/Jakarta')->format('d-M-Y H:i:s') }}</span> WIB
        </div>
    </div>

    @if(isset($message))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ $message }}</p>
            </div>
            <a href="{{ route('user-perencanaan') }}" class="inline-block mt-2 text-blue-600 hover:text-blue-800">
                Buat Perencanaan Sekarang
            </a>
        </div>
    @else
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-md">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <div class="max-h-[600px] overflow-y-auto">
                <table class="w-full table-auto">
                    <thead class="sticky top-0 bg-gray-200">
                        <tr class="text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-start">No</th>
                            <th class="py-3 px-6 text-left">Bulan</th>
                            <th class="py-3 px-6 text-left">Pekan Ke</th>
                            <th class="py-3 px-6 text-left">Rentang Waktu</th>
                            <th class="py-3 px-6 text-left">Status</th>
                            <th class="py-3 px-6 text-left">Detail</th>
                            <th class="py-3 px-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        @foreach ($jurnals as $jurnal)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                                <td class="py-3 px-6 text-left">{{ $jurnal['bulan'] }}</td>
                                <td class="py-3 px-6 text-left">Minggu {{ $jurnal['pekan_ke'] }}</td>
                                <td class="py-3 px-6 text-left">
                                    {{ $jurnal['tanggal_mulai']->format('d-M-Y') }} s.d. {{ $jurnal['tanggal_akhir']->format('d-M-Y') }}
                                    @if($jurnal['is_current'])
                                        <span class="text-xs text-green-500">(Minggu Ini)</span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-left">
                                    @if($jurnal['jurnal_id'])
                                        @php
                                            $statusColors = [
                                                'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-800'],
                                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-800'],
                                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800']
                                            ];
                                            $status = $jurnal['status'] ?? 'pending';
                                            $statusText = [
                                                'approved' => 'Diterima',
                                                'rejected' => 'Ditolak',
                                                'pending' => 'Belum verifikasi'
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$status]['bg'] }} {{ $statusColors[$status]['text'] }}">
                                            {{ $statusText[$status] }}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                            Belum diisi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-left">
                                    @if (!empty($jurnal['task']))
                                        <a href="{{ route('user-jurnal-kegiatan.detail', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}"
                                        class="text-red-600 hover:text-red-900">View</a>
                                    @else
                                        <span class="text-gray-500">View</span>
                                    @endif
                                </td>
                            <td class="py-3 px-6 text-center">
                                @if ($jurnal['action'] == 'Isi')
                                    <a href="{{ route('user-jurnal-kegiatan.add', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}"
                                        class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">Isi</a>
                                @elseif ($jurnal['action'] == 'Edit')
                                    @if($jurnal['status'] === 'rejected')
                                        <a href="{{ route('user-jurnal-kegiatan.edit', $jurnal['jurnal_id']) }}"
                                            class="bg-yellow-600 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">Edit</a>
                                    @endif
                                @endif
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
    // Real-time clock update
    function updateClock() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        const date = now.getDate();
        const month = months[now.getMonth()];
        const year = now.getFullYear();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('real-time-clock').textContent =
            `${date}-${month}-${year} ${hours}:${minutes}:${seconds}`;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>
@endsection
