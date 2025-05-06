@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Detail Jurnal Kegiatan</h2>
        <div class="mb-4">
            <h3 class="font-semibold">Task</h3>
            <div class="border border-gray-300 p-4 rounded-md">
                <p class="text-gray-600 whitespace-pre-wrap break-words">{{ $jurnal->task }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
