@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Absensi</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Tambah Data Kehadiran</p>

        @if(!isset($perencanaan_id))
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md mb-6">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <p class="font-medium">Anda belum memiliki perencanaan aktif</p>
                </div>
                <p class="mt-2">Silakan buat perencanaan terlebih dahulu untuk mengisi absensi.</p>
                <a href="{{ route('perencanaan-user.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                    Buat Perencanaan
                </a>
            </div>
        @else
            <form action="{{ route('store-absensi-user') }}" method="POST" id="absensiForm">
                @csrf
                <input type="hidden" name="perencanaan_id" value="{{ $perencanaan_id }}">

                <div class="space-y-6">
                    <div class="grid sm:grid-cols-3 grid-cols-1 gap-6">
                        <div>
                            <label for="keterangan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Keterangan*</label>
                            <select name="keterangan" id="keterangan" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" required>
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="Hadir" {{ old('keterangan') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="Sakit" {{ old('keterangan') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="Izin" {{ old('keterangan') == 'Izin' ? 'selected' : '' }}>Izin</option>
                            </select>
                            @error('keterangan')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div id="jamMasukContainer">
                            <label for="jam_masuk" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Masuk*</label>
                            <input type="time" name="jam_masuk" id="jam_masuk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_masuk') }}">
                            @error('jam_masuk')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div id="jamKeluarContainer">
                            <label for="jam_keluar" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Keluar*</label>
                            <input type="time" name="jam_keluar" id="jam_keluar" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_keluar') }}">
                            @error('jam_keluar')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div id="catatanContainer" class="hidden">
                        <label for="catatan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Catatan*</label>
                        <textarea name="catatan" id="catatan" rows="3" class="rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3 py-2">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="relative h-12 pt-3 mb-4">
                        <label for="tanggal" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Tanggal*</label>
                        <input type="date" name="tanggal" id="tanggal" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full pl-10 p-5" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex pt-5 justify-end gap-2">
                        <a href="{{ route('absensi-user') }}">
                            <button type="button" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                                Kembali
                            </button>
                        </a>
                        <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const keteranganSelect = document.getElementById('keterangan');
        const jamMasukContainer = document.getElementById('jamMasukContainer');
        const jamKeluarContainer = document.getElementById('jamKeluarContainer');
        const catatanContainer = document.getElementById('catatanContainer');
        const jamMasukInput = document.getElementById('jam_masuk');
        const jamKeluarInput = document.getElementById('jam_keluar');
        const catatanInput = document.getElementById('catatan');

        function toggleFields() {
            const keterangan = keteranganSelect.value;

            if (keterangan === 'Hadir') {
                jamMasukContainer.style.display = 'block';
                jamKeluarContainer.style.display = 'block';
                catatanContainer.style.display = 'none';

                jamMasukInput.required = true;
                jamKeluarInput.required = true;
                catatanInput.required = false;
            }
            else if (keterangan === 'Sakit' || keterangan === 'Izin') {
                jamMasukContainer.style.display = 'none';
                jamKeluarContainer.style.display = 'none';
                catatanContainer.style.display = 'block';

                jamMasukInput.required = false;
                jamKeluarInput.required = false;
                catatanInput.required = true;
            }
            else {
                jamMasukContainer.style.display = 'none';
                jamKeluarContainer.style.display = 'none';
                catatanContainer.style.display = 'none';

                jamMasukInput.required = false;
                jamKeluarInput.required = false;
                catatanInput.required = false;
            }
        }

        // Initialize on load
        toggleFields();

        // Add event listener
        keteranganSelect.addEventListener('change', toggleFields);

        // Form validation
        document.getElementById('absensiForm').addEventListener('submit', function(e) {
            const keterangan = keteranganSelect.value;
            let isValid = true;

            // Reset error states
            document.querySelectorAll('.text-red-500').forEach(el => el.remove());
            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.classList.remove('border-red-500');
            });

            // Validate keterangan
            if (!keterangan) {
                keteranganSelect.classList.add('border-red-500');
                const error = document.createElement('span');
                error.className = 'text-red-500 text-xs';
                error.textContent = 'Keterangan harus diisi';
                keteranganSelect.parentNode.appendChild(error);
                isValid = false;
            }

            // Validate based on keterangan
            if (keterangan === 'Hadir') {
                if (!jamMasukInput.value) {
                    jamMasukInput.classList.add('border-red-500');
                    const error = document.createElement('span');
                    error.className = 'text-red-500 text-xs';
                    error.textContent = 'Jam masuk harus diisi';
                    jamMasukInput.parentNode.appendChild(error);
                    isValid = false;
                }
                if (!jamKeluarInput.value) {
                    jamKeluarInput.classList.add('border-red-500');
                    const error = document.createElement('span');
                    error.className = 'text-red-500 text-xs';
                    error.textContent = 'Jam keluar harus diisi';
                    jamKeluarInput.parentNode.appendChild(error);
                    isValid = false;
                }
                if (jamMasukInput.value && jamKeluarInput.value && jamKeluarInput.value <= jamMasukInput.value) {
                    jamKeluarInput.classList.add('border-red-500');
                    const error = document.createElement('span');
                    error.className = 'text-red-500 text-xs';
                    error.textContent = 'Jam keluar harus setelah jam masuk';
                    jamKeluarInput.parentNode.appendChild(error);
                    isValid = false;
                }
            }
            else if (keterangan === 'Sakit' || keterangan === 'Izin') {
                if (!catatanInput.value) {
                    catatanInput.classList.add('border-red-500');
                    const error = document.createElement('span');
                    error.className = 'text-red-500 text-xs';
                    error.textContent = 'Catatan harus diisi';
                    catatanInput.parentNode.appendChild(error);
                    isValid = false;
                }
            }

            // Validate tanggal
            if (!document.getElementById('tanggal').value) {
                document.getElementById('tanggal').classList.add('border-red-500');
                const error = document.createElement('span');
                error.className = 'text-red-500 text-xs';
                error.textContent = 'Tanggal harus diisi';
                document.getElementById('tanggal').parentNode.appendChild(error);
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Mohon lengkapi semua kolom yang wajib diisi.',
                    icon: 'warning',
                    confirmButtonColor: '#2563eb',
                    confirmButtonText: 'Oke',
                });
            }
        });
    });
</script>
@endsection
