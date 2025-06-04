@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header Card -->
    <div class="bg-[#1C2938] rounded-t-xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="bg-white/20 p-3 rounded-full">
                <i class="fas fa-calendar-check text-3xl text-white"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-white">Tambah Absensi</h2>
                <p class="text-blue-100 mt-1">Catat kehadiran Anda hari ini</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-b-xl shadow-lg p-6 md:p-8">
        <form action="{{ route('user-store-absensi') }}" method="POST" id="absensiForm" class="space-y-8">
            @csrf
            <input type="hidden" name="perencanaan_id" value="{{ $perencanaan_id }}">
            <!-- Status Kehadiran Card -->
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    Status Kehadiran
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Keterangan Field -->
                    <div class="col-span-1 md:col-span-3">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Kehadiran</label>
                        <select name="keterangan" id="keterangan"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-200 bg-white" required>
                            <option value="">-- Kehadiran --</option>
                            <option value="Hadir" {{ old('keterangan') == 'Hadir' ? 'selected' : '' }} class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> Hadir
                            </option>
                            <option value="Sakit" {{ old('keterangan') == 'Sakit' ? 'selected' : '' }}>
                                <i class="fas fa-thermometer-half mr-2"></i> Sakit
                            </option>
                            <option value="Izin" {{ old('keterangan') == 'Izin' ? 'selected' : '' }}>
                                <i class="fas fa-user-clock mr-2"></i> Izin
                            </option>
                        </select>
                        @error('keterangan')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jam Masuk Field (Conditional) -->
                    <div id="jamMasukContainer" class="hidden transform transition-all duration-300">
                        <label for="jam_masuk" class="block text-sm font-medium text-gray-700 mb-2">Jam Masuk</label>
                        <div class="relative">
                            <input type="time" name="jam_masuk" id="jam_masuk"
                                class="w-full px-4 py-3 pl-10 bg-white border border-gray-300 rounded-lg transition duration-200"
                                value="{{ old('jam_masuk') }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                        </div>
                        @error('jam_masuk')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jam Keluar Field (Conditional) -->
                    <div id="jamKeluarContainer" class="hidden transform transition-all duration-300">
                        <label for="jam_keluar" class="block text-sm font-medium text-gray-700 mb-2">Jam Keluar</label>
                        <div class="relative">
                            <input type="time" name="jam_keluar" id="jam_keluar"
                                class="w-full px-4 py-3 pl-10 bg-white border border-gray-300 rounded-lg transition duration-200"
                                value="{{ old('jam_keluar') }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                        </div>
                        @error('jam_keluar')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Catatan Card (Conditional) -->
            <div id="catatanContainer" class="hidden transform transition-all duration-300 bg-gray-50 rounded-xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    Catatan
                </h3>
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Tambahan</label>
                    <textarea name="catatan" id="catatan" rows="3"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg transition duration-200"
                        placeholder="Masukkan alasan sakit/izin...">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tanggal Card -->
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    Tanggal Absensi
                </h3>
                <div class="relative">
                    <input type="date" name="tanggal" id="tanggal"
                        class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg transition duration-200"
                        value="{{ old('tanggal', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                </div>
                @error('tanggal')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button Group -->
            <div class="flex pt-5 justify-end gap-2">
                <a href="{{ route('user-absensi') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                    Simpan
                </button>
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
            const tanggalInput = document.getElementById('tanggal');
            const today = new Date().toISOString().split('T')[0];

            if (!tanggalInput.value) {
                tanggalInput.classList.add('border-red-500');
                const error = document.createElement('span');
                error.className = 'text-red-500 text-xs';
                error.textContent = 'Tanggal harus diisi';
                tanggalInput.parentNode.appendChild(error);
                isValid = false;
            }
            else if (tanggalInput.value > today) {
                tanggalInput.classList.add('border-red-500');
                const error = document.createElement('span');
                error.className = 'text-red-500 text-xs';
                error.textContent = 'Tanggal tidak boleh lebih dari hari ini';
                tanggalInput.parentNode.appendChild(error);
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

        // Set max date to today
        document.getElementById('tanggal').max = new Date().toISOString().split('T')[0];

        // Tampilkan pesan error jika ada
        @if(session('error'))
            Swal.fire({
                title: 'Perhatian!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke',
            });
        @endif
    });
</script>
@endsection
