@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar jurnal kegiatan, {{ $user->name }}</h2> 
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Pekan Ke</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($jurnals as $jurnal)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $jurnal['bulan'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $jurnal['pekan_ke'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($jurnal['tanggal_mulai'])->format('d-M-Y') }} s.d.
                                {{ \Carbon\Carbon::parse($jurnal['tanggal_akhir'])->format('d-M-Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-left text-sm text-gray-900">
                                @if (!empty($jurnal['task']))
                                    <a href="{{ route('admin.detail-jurnal', $jurnal['jurnal_id']) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                @else
                                    <span class="text-gray-500">Detail</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Back Button -->
        <div class="p-6 border-t border-gray-200 flex justify-end">
            <a href="{{ route('jurnal-admin') }}" 
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
