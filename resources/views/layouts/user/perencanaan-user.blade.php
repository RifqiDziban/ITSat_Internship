{{-- resources/views/layouts/user/perencanaan-user.blade.php --}}
@extends('components.user-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Modal Form for Add Data -->
    <div id="formModal" class="fixed inset-0 bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg">
            <h2 class="text-lg font-semibold mb-4" id="formTitle">Lengkapi Perencanaan</h2>
            <form id="formPerencanaan" action="{{ route('user.perencanaan.store') }}" method="POST">
                @csrf
                <input type="hidden" id="perencanaan_id">

                <!-- Nama User -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" id="nama" name="nama" class="mt-1 block w-full bg-gray-200 rounded-md border border-gray-300 shadow-sm p-2" value="{{ auth()->user()->name }}" disabled>
                </div>

                <!-- Jobdesk -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jobdesk</label>
                    <select name="jobdesk" id="jobdesk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3">
                        <option value="">-- Pilih Jobdesk --</option>
                        <option value="IT Support">IT Support</option>
                        <option value="IT Operation">IT Operation</option>
                        <option value="Full Stuck Developer">Full Stuck Developer</option>
                        <option value="Web Developer">Web Developer</option>
                        <option value="Mobile Developer">Mobile Developer</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Data Analyst">Data Analyst</option>
                        <option value="System Analyst">System Analyst</option>
                        <option value="UI/UX">UI/UX Design</option>
                    </select>
                </div>

                <!-- Tanggal Mulai dan Selesai -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" name="tanggal_akhir" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm p-2" required>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeFormModal()" class="px-4 py-2 bg-gray-300 rounded-md hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Perencanaan Kegiatan</h1>
        <button onclick="window.location.href = '{{ route('perencanaan.create') }}'" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
            Lengkapi
        </button>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Jobdesk</th>
                    <th class="py-3 px-6 text-left">Fee</th>
                    <th class="py-3 px-6 text-left">Periode Magang</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @forelse ($perencanaans as $perencanaan)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left">{{ $perencanaan->user->name }}</td>
                        <td class="py-3 px-6 text-left">{{ $perencanaan->jobdesk }}</td>
                        <td class="py-3 px-6 text-left">
                            {{ $perencanaan->fee ? 'Rp ' . number_format($perencanaan->fee, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-6 text-left">{{ $perencanaan->tanggal_mulai }} sd {{ $perencanaan->tanggal_akhir }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-3 text-gray-500">Belum ada data perencanaan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
