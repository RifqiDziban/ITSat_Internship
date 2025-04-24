{{-- resources/views/layouts/user/lengkapi-perencanaan.blade.php --}}
@extends('components.user-layout')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-xl font-semibold">Lengkapi Perencanaan Magang</h2>
        <form action="{{ route('user.perencanaan.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium">Nama</label>
                <input type="text" id="nama" name="nama" class="w-full rounded-md border-gray-300 p-2" value="{{ auth()->user()->name }}" disabled>
            </div>

            <div class="mb-4">
                <label for="jobdesk" class="block text-sm font-medium">Jobdesk</label>
                <select name="jobdesk" id="jobdesk" class="w-full border rounded-md p-2">
                    <option value="">-- Pilih Jobdesk --</option>
                    <option value="IT Support">IT Support</option>
                    <option value="IT Operation">IT Operation</option>
                    <option value="Full Stack Developer">Full Stack Developer</option>
                    <option value="Web Developer">Web Developer</option>
                    <option value="Mobile Developer">Mobile Developer</option>
                    <option value="Data Science">Data Science</option>
                    <option value="Data Analyst">Data Analyst</option>
                    <option value="System Analyst">System Analyst</option>
                    <option value="UI/UX">UI/UX</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="tanggal_mulai" class="block text-sm font-medium">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="w-full border rounded-md p-2" required>
            </div>

            <div class="mb-4">
                <label for="tanggal_akhir" class="block text-sm font-medium">Tanggal Selesai</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="w-full border rounded-md p-2" required>
            </div>

            <div class="flex justify-between gap-4">
                <a href="{{ route('perencanaan-user') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">Kembali</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Simpan</button>
            </div>
        </form>
    </div>
@endsection
