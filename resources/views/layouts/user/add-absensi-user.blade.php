@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Absensi</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Tambah Data Kehadiran</p>

        <!-- Form to add attendance -->
        <form action="{{ route('store-absensi-user') }}" method="POST">
            @csrf  <!-- CSRF protection -->

            <div class="space-y-6">
                <div class="grid sm:grid-cols-3 grid-cols-1 gap-6">
                    <div>
                        <label for="keterangan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Keterangan</label>
                        <select name="keterangan" id="keterangan" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3">
                            <option value="">-- Pilih Keterangan --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                        </select>
                        @error('keterangan')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_masuk" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_masuk') }}">
                        @error('jam_masuk')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_keluar" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="jam_keluar" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_keluar') }}">
                        @error('jam_keluar')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="relative h-12 pt-3 mb-4">
                    <input type="date" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full pl-10 p-5" name="tanggal" value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('absensi-user') }}">
                        <button type="button" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                            Kembali
                        </button>
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
