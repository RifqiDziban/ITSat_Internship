@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Perencanaan Kegiatan</h1>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">No</th>
                    <th class="py-3 px-6 text-left">Jobdesk</th>
                    <th class="py-3 px-6 text-left">Fee</th>
                    <th class="py-3 px-6 text-left">Periode Magang</th>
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
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
