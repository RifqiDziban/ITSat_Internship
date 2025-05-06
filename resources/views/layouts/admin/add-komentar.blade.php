@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Tambah Komentar untuk Jurnal</h2>

        <div class="mb-4">
            <h3 class="font-semibold">Nama User: {{ $jurnal->user->name }}</h3>
            <p class="text-gray-600">Email: {{ $jurnal->user->email }}</p>
            <p class="text-gray-600">Pekan ke: {{ $jurnal->pekan_ke }}</p>
            <p class="text-gray-600">Tanggal: {{ \Carbon\Carbon::parse($jurnal->tanggal_mulai)->format('d-M-Y') }} s.d. {{ \Carbon\Carbon::parse($jurnal->tanggal_akhir)->format('d-M-Y') }}</p>
        </div>

        <form action="{{ route('admin.store-komentar', $jurnal->id) }}" method="POST">
            @csrf
            <textarea name="komentar" class="w-full p-2 mt-3 border rounded-md" placeholder="Tambah komentar" required></textarea>
            <button type="submit" class="mt-2 bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">Tambah Komentar</button>
        </form>
    </div>
</div>
@endsection
