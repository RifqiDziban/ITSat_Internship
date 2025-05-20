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
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-start">No</th>
                        <th class="py-3 px-6 text-left">Bulan</th>
                        <th class="py-3 px-6 text-left">Pekan Ke</th>
                        <th class="py-3 px-6 text-left">Rentang Waktu</th>
                        <th class="py-3 px-6 text-left">Detail</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach ($jurnals as $jurnal)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                            <td class="py-3 px-6 text-left">{{ $jurnal['bulan'] }}</td>
                            <td class="py-3 px-6 text-left">{{ $jurnal['pekan_ke'] }}</td>
                            <td class="py-3 px-6 text-left">
                                {{ $jurnal['tanggal_mulai']->format('d-M-Y') }} s.d. {{ $jurnal['tanggal_akhir']->format('d-M-Y') }}
                                @if($jurnal['is_current'])
                                    <span class="text-xs text-green-500">(Minggu Ini)</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-left">
                                @if (!empty($jurnal['task']))
                                    <a href="{{ route('jurnal-user.detail', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}"
                                    class="text-blue-600 hover:text-blue-900">Lihat</a>
                                @else
                                    <span class="text-gray-500">Lihat</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center">
                            @if ($jurnal['action'] == 'Isi')
                                <a href="{{ route('jurnal-user.create', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}"
                                    class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">Isi</a>
                                    @elseif ($jurnal['action'] == 'Edit')
                                    <a href="{{ route('jurnal-user.edit', $jurnal['jurnal_id']) }}"
                                        class="bg-yellow-600 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
    // Real-time clock update
    function updateClock() {
        const now = new Date();
        const options = {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };

        // Format date manually for Indonesian format
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        const dayName = days[now.getDay()];
        const date = now.getDate();
        const month = months[now.getMonth()];
        const year = now.getFullYear();

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        const dateStr = `${date}-${month}-${year} ${hours}:${minutes}:${seconds}`;

        document.getElementById('real-time-clock').textContent = dateStr;
    }

    // Update clock every second
    updateClock();
    setInterval(updateClock, 1000);

    // Function to check and update week status (optional)
    function checkWeekStatus() {
        // You can add logic here to auto-refresh the week status if needed
        // This would require AJAX calls to your backend
    }
</script>
@endsection
