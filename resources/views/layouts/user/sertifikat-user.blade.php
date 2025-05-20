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

        @if($penilaian && $penilaian->sertifikat_path)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded-xl overflow-hidden">
                <div class="bg-gray-50 p-4 border-b">
                    <h3 class="font-semibold text-gray-800">Sertifikat Magang</h3>
                    <p class="text-sm text-gray-600">Periode: {{ $penilaian->perencanaan->tanggal_mulai }} - {{ $penilaian->perencanaan->tanggal_akhir }}</p>
                </div>
                <div class="p-6">
                    <div class="aspect-[3/2] bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-certificate text-6xl text-gray-400"></i>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <a href="{{ route('user.download.sertifikat', $penilaian->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                            <i class="fas fa-download"></i>
                            Unduh
                        </a>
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
                            <p class="mt-1 text-gray-900">{{ $penilaian->updated_at->format('d F Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                Tersedia
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Anda belum memiliki sertifikat magang. Silakan hubungi admin untuk informasi lebih lanjut.
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
