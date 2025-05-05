@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Detail Jurnal Kegiatan</h2>

        <div class="mb-4">
            <h3 class="font-semibold">Nama User: {{ $user->name }}</h3>
            <p class="text-gray-600">Email: {{ $user->email }}</p>

            <!-- Cek apakah profile ada sebelum menampilkan photo_profile -->
            <img src="{{ $user->profile ? asset('storage/' . $user->profile->photo_profile) : 'https://via.placeholder.com/100' }}" alt="Profile Photo" class="h-20 w-20 rounded-full">
        </div>

        @foreach ($user->jurnals as $jurnal)
            <div class="p-4 border-t border-gray-200">
                <h4 class="font-medium">{{ $jurnal->pekan_ke }} - {{ $jurnal->tanggal_mulai }} s.d. {{ $jurnal->tanggal_akhir }}</h4>
                <p>{{ $jurnal->task }}</p>

                @if($jurnal->komentars && $jurnal->komentars->isNotEmpty())
                    <div class="mt-2">
                        @foreach ($jurnal->komentars as $komentar)
                            <p class="text-sm text-gray-500">Komentar: {{ $komentar->komentar }}</p>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Belum ada komentar.</p>
                @endif

                <form action="{{ route('admin.store-komentar', $jurnal->id) }}" method="POST">
                    @csrf
                    <textarea name="komentar" class="w-full p-2 mt-3 border rounded-md" placeholder="Tambah komentar"></textarea>
                    <button type="submit" class="mt-2 bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">Tambah Komentar</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
