@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center gap-4 mb-6">
            <i class="fas fa-award text-blue-600" style="font-size: 3rem;"></i>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Sertifikat Magang</h2>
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
                        <i class="fas fa-file-certificate text-6xl text-gray-400"></i>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                            <i class="fas fa-download"></i>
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