@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Log Kegiatan</h1>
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
                            <td class="py-3 px-6 text-left">{{ $jurnal['bulan'] }}</td>
                            <td class="py-3 px-6 text-left">{{ $jurnal['pekan_ke'] }}</td>
                            <td class="py-3 px-6 text-left">{{ $jurnal['tanggal_mulai']->format('d-M-Y') }} s.d. {{ $jurnal['tanggal_akhir']->format('d-M-Y') }}</td>
                            <td class="py-3 px-6 text-left">
                                <!-- Cek apakah task sudah diisi -->
                                @if (!empty($jurnal['task']))
                                    <a href="{{ route('jurnal-user.detail', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                @else
                                    <span class="text-gray-500">Detail</span> <!-- Tampilkan jika task belum diisi -->
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center">
                                @if ($jurnal['action'] == 'Isi')
                                    <a href="{{ route('jurnal-user.create', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">Isi</a>
                                @elseif ($jurnal['action'] == 'Edit')
                                    <a href="{{ route('jurnal-user.create', ['id' => $jurnal['perencanaan_id'], 'pekan' => $jurnal['pekan_ke']]) }}" class="bg-yellow-600 text-white px-6 py-2 rounded-md hover:bg-yellow-500 transition duration-300">Edit</a>
                                @else
                                    <span class="text-gray-500">{{ $jurnal['action'] }}</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
