@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
<section class="flex flex-col gap-4 min-h-screen p-6">
    <div class="flex items-center justify-between bg-white rounded-2xl p-6 shadow-md">
        <div class="flex items-center gap-4">
            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Absensi</h2>
                <p class="text-gray-600 text-sm">Catat kehadiran Anda setiap hari dengan mudah.</p>
            </div>
        </div>
        <a href="{{ route('absensi-user') }}" class="flex items-center justify-center w-8 h-8 rounded-full bg-white border hover:bg-gray-100">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="flex items-center justify-between bg-white rounded-2xl p-6 shadow-md">
        <div class="flex items-center gap-4">
            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7H8m0 4h8m-8 4h6m2 6H6a2 2 0 01-2-2V6a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2z" />
            </svg>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Jurnal</h2>
                <p class="text-gray-600 text-sm">Ayo isi Jurnal Anda untuk memantau progres Anda.</p>
            </div>
        </div>
        <a href="{{ route('jurnal-user') }}" class="flex items-center justify-center w-8 h-8 rounded-full bg-white border hover:bg-gray-100">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</section>
</div>
@endsection
