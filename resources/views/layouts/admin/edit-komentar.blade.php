@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Edit Komentar untuk Jurnal</h2>

        <div class="mb-4">
            <h3 class="font-semibold">Nama User: {{ $komentar->jurnal->user->name }}</h3>
            <p class="text-gray-600">Email: {{ $komentar->jurnal->user->email }}</p>
            <p class="text-gray-600">Pekan ke: {{ $komentar->jurnal->pekan_ke }}</p>
        </div>

        <form action="{{ route('admin.update-komentar', $komentar->id) }}" method="POST">
            @csrf
            @method('PUT')
            <textarea name="komentar" class="w-full p-2 mt-3 border rounded-md" placeholder="Edit komentar" required>{{ $komentar->komentar }}</textarea>
            <button type="submit" class="mt-2 bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">Update Komentar</button>
        </form>
    </div>
</div>

@endsection
