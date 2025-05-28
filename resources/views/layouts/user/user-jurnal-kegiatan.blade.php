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
        <div class="alert alert-warning">
            <p>{{ $message }}</p>
        </div>
    @else
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                <p>{{ session('success') }}</p>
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
