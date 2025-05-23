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
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($jurnalsPerBulan as $bulanData)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $bulanData['bulan'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($bulanData['tanggal_mulai'])->format('d-M-Y') }} s.d.
                                {{ \Carbon\Carbon::parse($bulanData['tanggal_akhir'])->format('d-M-Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                @if ($bulanData['jurnals']->isNotEmpty())
                                <a href="{{ route('reviewer.v-detail-jurnal-kegiatan', $bulanData['jurnals']->first()->id) }}" 
                                    class="text-blue-600 hover:text-blue-900">View</a>
                                @else
                                <span class="text-gray-500">Belum ada jurnal</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">
                                @if ($bulanData['jurnals']->isNotEmpty())
                                <div class="flex space-x-2">
                                    <form action="{{ route('reviewer.add-comment', $bulanData['jurnals']->first()->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="comment" value="Jurnal disetujui">
                                        <button type="submit" name="status" value="approved"
                                            class="px-2 py-1 bg-blue-500 text-white text-xs rounded hover:bg-gray-900 transition-colors duration-300">
                                            <i class="fas fa-check mr-1"></i>Setuju
                                        </button>
                                    </form>
                                    <form action="{{ route('reviewer.add-comment', $bulanData['jurnals']->first()->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="comment" value="Jurnal ditolak">
                                        <button type="submit" name="status" value="rejected"
                                            class="px-2 py-1 bg-red-500 text-white text-xs rounded hover:bg-gray-900 transition-colors duration-300">
                                            <i class="fas fa-times mr-1"></i>Tolak
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection