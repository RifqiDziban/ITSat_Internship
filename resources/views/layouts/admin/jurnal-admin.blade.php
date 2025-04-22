@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Data Log Kegiatan</h1>
        <div class="flex items-center gap-2">
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Tanggal</th>
                    <th class="py-3 px-6 text-left">Pekan Ke</th>
                    <th class="py-3 px-6 text-left">Rentang Waktu</th>
                    <th class="py-3 px-6 text-left">Detail</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left"></td>
                    <td class="py-3 px-6 text-left">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        </span>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('edit-jurnal-user') }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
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
