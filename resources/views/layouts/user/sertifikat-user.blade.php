@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center gap-4 mb-6">
            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7H8m8 4H8m6 4H8m12 1V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14l4-2 4 2 4-2 4 2z"/>
            </svg>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Sertifikat Magang</h2>
                <p class="text-gray-600">Unduh sertifikat magang Anda</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded-xl overflow-hidden">
                <div class="bg-gray-50 p-4 border-b">
                    <h3 class="font-semibold text-gray-800">Sertifikat Magang</h3>
                    <p class="text-sm text-gray-600">Periode: Januari - Juni 2024</p>
                </div>
                <div class="p-6">
                    <div class="aspect-[3/2] bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="border rounded-xl overflow-hidden">
                <div class="bg-gray-50 p-4 border-b">
                    <h3 class="font-semibold text-gray-800">Informasi Sertifikat</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                            <p class="mt-1 text-gray-900">Telkom Satelit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Terbit</label>
                            <p class="mt-1 text-gray-900">-</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                Pending
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection