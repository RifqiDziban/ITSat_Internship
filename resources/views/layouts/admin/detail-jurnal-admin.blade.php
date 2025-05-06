@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Detail Jurnal Kegiatan</h2>

        <div class="mb-4">
            <h3 class="font-semibold">Nama User: {{ $user->name }}</h3>
            <p class="text-gray-600">Email: {{ $user->email }}</p>
            <p class="text-gray-600">Pekan ke: {{ $jurnal->pekan_ke }}</p>
            <p class="text-gray-600">Tanggal: {{ \Carbon\Carbon::parse($jurnal->tanggal_mulai)->format('d-M-Y') }} s.d. {{ \Carbon\Carbon::parse($jurnal->tanggal_akhir)->format('d-M-Y') }}</p>
        </div>

        <div class="border border-gray-300 p-4 rounded-md">
            <h3 class="font-semibold">Task:</h3>
            <p class="text-gray-600 whitespace-pre-wrap break-words">{{ $jurnal->task }}</p>
        </div>
    </div>
</div>

@endsection
