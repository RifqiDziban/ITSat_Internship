@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('add-absensi-user') }}">
                <button class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                    +
                </button>
            </a>
            <a href="{{ route('log-kegiatan-user') }}">
                <button class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                    Kembali
                </button>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-start">No</th>
                    <th class="py-3 px-6 text-start">Tanggal</th>
                    <th class="py-3 px-6 text-start">Jam Masuk</th>
                    <th class="py-3 px-6 text-start">Jam Keluar</th>
                    <th class="py-3 px-6 text-center">Keterangan</th>
                    <th class="py-3 px-6 text-start">Catatan</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($absensis as $absensi)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6 text-start">{{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="py-3 px-6 text-start">{{ $absensi->jam_masuk }}</td>
                        <td class="py-3 px-6 text-start">{{ $absensi->jam_keluar }}</td>
                        <td class="py-3 px-6 text-center">{{ $absensi->keterangan }}</td>
                        <td class="py-3 px-6 text-start">{{ $absensi->catatan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
