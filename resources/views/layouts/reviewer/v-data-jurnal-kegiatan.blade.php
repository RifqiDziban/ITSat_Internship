@extends('components.reviewer-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800">Daftar jurnal kegiatan, {{ $user->name }}</h2>
                <a href="{{ route('v-daftar-jurnal') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Pekan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($jurnalBlocks as $block)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                           <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">Bulan {{ $block['block_number'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                {{ $block['tanggal_mulai']->format('d-M-Y') }} s.d.
                                {{ $block['tanggal_akhir']->format('d-M-Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                Pekan {{ $block['pekan_mulai'] }} - {{ $block['pekan_akhir'] }} ({{ $block['total_pekan'] }} Pekan)
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm">
                                @if($block['is_completed'])
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                        Completed
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                <a href="{{ route('reviewer.v-detail-jurnal-kegiatan', ['id' => $user->id, 'block' => $block['block_number']]) }}"
                                    class="text-red-600 hover:text-red-900">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
