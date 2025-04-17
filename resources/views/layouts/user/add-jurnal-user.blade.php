@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Log Kegiatan</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Tambah data log kegiatan</p>
        
        <form action="#" method="POST">
            @csrf
            <div class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="pekan" class="block text-sm font-medium text-gray-700 mb-1">Pekan ke</label>
                        <input type="text" name="pekan" id="pekan" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-1 gap-6">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm" required>
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm" required>
                    </div>
                </div>
                <div>
                    <label for="task" class="block text-sm font-medium text-gray-700 mb-1">Task</label>
                    <small class="text-gray-500 italic">*Silakan ceritakan tugas dan tanggung jawab yang dilakukan pada pekan ini</small>
                    <input type="text" name="task" id="task" class="h-12 border border-gray-300 rounded-md w-full px-3 text-sm" required>
                </div>
                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('jurnal-user') }}">
                        <button class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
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
