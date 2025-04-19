@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Kehadiran</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('add-absensi-user') }}">
                <button class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                    +
                </button>
            </a>
            <a href="{{ route('log-kegiatan-user') }}">
                <button class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                    Kembali
                </button>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Tanggal</th>
                    <th class="py-3 px-6 text-left">Jam Masuk</th>
                    <th class="py-3 px-6 text-left">Jam Keluar</th>
                    <th class="py-3 px-6 text-left">Keterangan</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        </span>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('edit-absensi-user') }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="" class="w-4 ml-2 transform hover:text-red-500 hover:scale-110" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
