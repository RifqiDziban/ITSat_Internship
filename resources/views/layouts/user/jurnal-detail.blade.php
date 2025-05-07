@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Detail Jurnal Kegiatan</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Lihat detail task mingguan</p>

        <div class="mb-6">
            <h3 class="font-semibold">Pekan Ke: {{ $jurnal->pekan_ke }}</h3>
            <p class="text-sm text-gray-600">Rentang Waktu: {{ $jurnal->tanggal_mulai->format('d-M-Y') }} s.d. {{ $jurnal->tanggal_akhir->format('d-M-Y') }}</p>
        </div>

        <div class="mb-6">
            <h4 class="font-semibold">Task</h4>
            <p>{{ $jurnal->task }}</p>
        </div>

        <!-- Tombol untuk kembali ke halaman jurnal-user -->
        <div class="flex justify-end">
            <a href="{{ route('jurnal-user') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Kembali</a>
        </div>

        <!-- Jika masih dalam kurun waktu 1 minggu, tampilkan tombol Edit -->
        @if (Carbon\Carbon::now()->between($jurnal->tanggal_mulai, $jurnal->tanggal_akhir))
            <div class="flex justify-end mt-4">
                <a href="{{ route('jurnal-user.edit', $jurnal->id) }}" class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600">Edit</a>
            </div>
        @else
            <div class="mt-4 text-gray-500">Jurnal ini tidak bisa diedit lagi karena sudah lewat kurun waktunya.</div>
        @endif
    </div>
</div>
@endsection
