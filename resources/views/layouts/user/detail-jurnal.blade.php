@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Detail Jurnal Kegiatan</h2>

        <!-- Tampilkan task yang diisi oleh user -->
        <div class="mb-4">
            <h3 class="font-semibold">Task</h3>
            <div class="border border-gray-300 p-4 rounded-md">
                <p class="text-gray-600 whitespace-pre-wrap break-words">{{ $jurnal->task }}</p>
            </div>
        </div>

        <!-- Admin dapat menambahkan komentar -->
        @if (auth()->user()->role == 'admin')
        <div class="mt-6">
            <h3 class="font-semibold">Komentar:</h3>
            @foreach ($jurnal->komentars as $komentar)
                <p class="text-gray-600">{{ $komentar->komentar }}</p>
            @endforeach

            <!-- Form untuk menambahkan komentar (admin only) -->
            <form action="{{ route('admin.store-komentar', $jurnal->id) }}" method="POST" class="mt-4">
                @csrf
                <textarea name="komentar" class="w-full p-2 mt-3 border rounded-md" placeholder="Tambah komentar" required></textarea>
                <button type="submit" class="mt-2 bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">Tambah Komentar</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
