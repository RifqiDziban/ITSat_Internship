@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Daftar Jurnal User</h2>
            <p class="text-gray-500 mt-1">Kelola jurnal kegiatan user yang sudah diinputkan.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Pekan Ke</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Komentar</th>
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
                                <!-- Cek apakah task sudah diisi -->
                                @if (!empty($jurnal['task']))
                                    <!-- Link to the 'detail' route -->
                                    <a href="{{ route('admin.detail-jurnal', $jurnal['jurnal_id']) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                @else
                                    <span class="text-gray-500">Detail</span> <!-- Tampilkan jika task belum diisi -->
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                @if($jurnal['action'] == 'Isi')
                                    <a href="{{ route('admin.komentar', $jurnal['jurnal_id']) }}" class="text-green-600 hover:text-green-900">Komentar</a>
                                @elseif($jurnal['action'] == 'Edit')
                                    <a href="{{ route('admin.komentar', $jurnal['jurnal_id']) }}" class="text-green-600 hover:text-green-900">Komentar</a>
                                @else
                                    <span class="text-gray-500">{{ $jurnal['action'] }}</span>
                                @endif

                                @if($jurnal['komentar']) <!-- Show edit and delete if a comment exists -->
                                    <div class="mt-2">
                                        <a href="{{ route('admin.edit-komentar', $jurnal['komentar']->id) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                        <form action="{{ route('admin.delete-komentar', $jurnal['komentar']->id) }}" method="POST" class="inline-block ml-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </div>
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
