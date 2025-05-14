@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Edit Absensi</h2>

        <!-- Perencanaan Information Card -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
            <h3 class="font-medium text-gray-800 mb-2">Informasi Perencanaan Terkait</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600"><span class="font-medium">Jobdesk:</span> {{ $absensi->perencanaan->jobdesk ?? 'Tidak ada data' }}</p>
                    <p class="text-sm text-gray-600"><span class="font-medium">Periode:</span>
                        @if($absensi->perencanaan)
                            {{ \Carbon\Carbon::parse($absensi->perencanaan->tanggal_mulai)->translatedFormat('d M Y') }} -
                            {{ \Carbon\Carbon::parse($absensi->perencanaan->tanggal_akhir)->translatedFormat('d M Y') }}
                        @else
                            Tidak ada data
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600"><span class="font-medium">User:</span> {{ $absensi->user->name }}</p>
                    <p class="text-sm text-gray-600"><span class="font-medium">ID Perencanaan:</span> {{ $absensi->perencanaan_id ?? 'Tidak ada' }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('update-absensi-admin', $absensi->id) }}" method="POST" id="editAbsensiForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="perencanaan_id" value="{{ $absensi->perencanaan_id }}">

            <div class="space-y-6">
                <div class="grid sm:grid-cols-3 grid-cols-1 gap-6">
                    <div>
                        <label for="keterangan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Keterangan*</label>
                        <select name="keterangan" id="keterangan" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" required>
                            <option value="Hadir" {{ $absensi->keterangan == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Sakit" {{ $absensi->keterangan == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Izin" {{ $absensi->keterangan == 'Izin' ? 'selected' : '' }}>Izin</option>
                        </select>
                        @error('keterangan')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div id="jamMasukContainer" style="{{ $absensi->keterangan !== 'Hadir' ? 'display: none;' : '' }}">
                        <label for="jam_masuk" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Masuk*</label>
                        <input type="time" name="jam_masuk" id="jam_masuk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3"
                            value="{{ old('jam_masuk', $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '') }}"
                            {{ $absensi->keterangan === 'Hadir' ? 'required' : '' }}>
                        @error('jam_masuk')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div id="jamKeluarContainer" style="{{ $absensi->keterangan !== 'Hadir' ? 'display: none;' : '' }}">
                        <label for="jam_keluar" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Keluar*</label>
                        <input type="time" name="jam_keluar" id="jam_keluar" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3"
                            value="{{ old('jam_keluar', $absensi->jam_keluar ? \Carbon\Carbon::parse($absensi->jam_keluar)->format('H:i') : '') }}"
                            {{ $absensi->keterangan === 'Hadir' ? 'required' : '' }}>
                        @error('jam_keluar')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div id="catatanContainer" style="{{ $absensi->keterangan === 'Hadir' ? 'display: none;' : '' }}">
                    <label for="catatan" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Catatan*</label>
                    <textarea name="catatan" id="catatan" rows="3" class="rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3 py-2"
                        {{ $absensi->keterangan !== 'Hadir' ? 'required' : '' }}>{{ old('catatan', $absensi->catatan) }}</textarea>
                    @error('catatan')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative h-12 pt-3 mb-4">
                    <label for="tanggal" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Tanggal*</label>
                    <input type="date" name="tanggal" id="tanggal" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full pl-10 p-5"
                        value="{{ old('tanggal', \Carbon\Carbon::parse($absensi->tanggal)->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('absensi-admin', ['userId' => $absensi->user_id]) }}">
                        <button type="button" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-900 transition duration-300">
                            Batal
                        </button>
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-900 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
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
            else {
                jamMasukContainer.style.display = 'none';
                jamKeluarContainer.style.display = 'none';
                catatanContainer.style.display = 'block';

                jamMasukInput.required = false;
                jamKeluarInput.required = false;
                catatanInput.required = true;
            }
        }

        // Initialize on load
        toggleFields();

        // Add event listener
        keteranganSelect.addEventListener('change', toggleFields);

        // Form validation
        document.getElementById('editAbsensiForm').addEventListener('submit', function(e) {
            const keterangan = keteranganSelect.value;
            let isValid = true;

            // Reset error states
            document.querySelectorAll('.text-red-500').forEach(el => el.remove());
            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.classList.remove('border-red-500');
            });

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
            else {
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
