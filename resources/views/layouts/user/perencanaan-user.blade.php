@extends('components.user-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Perencanaan Kegiatan</h1>

        @if($perencanaans->isEmpty())
            <button onclick="window.location.href = '{{ route('user.perencanaan.lengkapi') }}'" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                Lengkapi
            </button>
        @endif
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-start">No</th>
                    <th class="py-3 px-6 text-start">Nama</th>
                    <th class="py-3 px-6 text-start">Jobdesk</th>
                    <th class="py-3 px-6 text-center">Fee</th>
                    <th class="py-3 px-6 text-center">Periode Magang</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @forelse ($perencanaans as $perencanaan)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-start">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6 text-start">{{ $perencanaan->user->name }}</td>
                        <td class="py-3 px-6 text-start">{{ $perencanaan->jobdesk }}</td>
                        <td class="py-3 px-6 text-center">
                            {{ $perencanaan->fee ? 'Rp ' . number_format($perencanaan->fee, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-6 text-center text-sm text-gray-900">
                            <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                <span class="inline-flex items-center justify-center bg-blue-600 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                    {{ \Carbon\Carbon::parse($perencanaan->tanggal_mulai)->format('d-m-Y') }}
                                </span>
                                <span class="text-sm">s.d</span>
                                <span class="inline-flex items-center justify-center bg-emerald-400 text-white text-sm font-semibold px-4 py-1 rounded-full min-w-[120px] text-center">
                                    {{ \Carbon\Carbon::parse($perencanaan->tanggal_akhir)->format('d-m-Y') }}
                                </span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-3 text-gray-900 italic">Silahkan Melengkapi Perencanaan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
