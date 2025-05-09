@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
            <h2 class="text-xl md:text-2xl font-bold text-white">Absensi</h2>
            <p class="text-sm text-blue-100">Tambah Data Kehadiran</p>
        </div>

        <!-- Form Section -->
        <div class="p-6">
            <form action="{{ route('store-absensi-user') }}" method="POST" id="absensiForm">
                @csrf

                <div class="space-y-6">
                    <!-- First Row - 3 Columns -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Keterangan Field -->
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan*</label>
                            <select name="keterangan" id="keterangan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="Hadir" {{ old('keterangan') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="Sakit" {{ old('keterangan') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="Izin" {{ old('keterangan') == 'Izin' ? 'selected' : '' }}>Izin</option>
                            </select>
                            @error('keterangan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jam Masuk Field (Conditional) -->
                        <div id="jamMasukContainer" class="hidden">
                            <label for="jam_masuk" class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk*</label>
                            <input type="time" name="jam_masuk" id="jam_masuk" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                value="{{ old('jam_masuk') }}">
                            @error('jam_masuk')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jam Keluar Field (Conditional) -->
                        <div id="jamKeluarContainer" class="hidden">
                            <label for="jam_keluar" class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar*</label>
                            <input type="time" name="jam_keluar" id="jam_keluar" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                value="{{ old('jam_keluar') }}">
                            @error('jam_keluar')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Second Row - Catatan Field (Conditional) -->
                    <div id="catatanContainer" class="hidden">
                        <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan*</label>
                        <textarea name="catatan" id="catatan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Third Row - Tanggal Field -->
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal*</label>
                        <div class="relative">
                            <input type="date" name="tanggal" id="tanggal" class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        @error('tanggal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button Group -->
                    <div class="flex justify-end space-x-4 pt-4">
                        <a href="{{ route('absensi-user') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                            Kembali
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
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

        // Function to show error messages
        function showError(inputElement, message) {
            // Remove existing error first
            const existingError = inputElement.parentNode.querySelector('.text-red-600');
            if (existingError) {
                existingError.remove();
            }

            inputElement.classList.add('border-red-500');
            inputElement.classList.remove('border-gray-300');
            inputElement.classList.remove('focus:border-blue-500');
            inputElement.classList.add('focus:border-red-500');

            const error = document.createElement('p');
            error.className = 'mt-1 text-sm text-red-600';
            error.textContent = message;
            inputElement.parentNode.appendChild(error);
        }

        // Function to clear errors
        function clearErrors() {
            document.querySelectorAll('.text-red-600').forEach(el => el.remove());
            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.classList.remove('border-red-500', 'focus:border-red-500');
                el.classList.add('border-gray-300', 'focus:border-blue-500');
            });
        }

        // Toggle fields based on keterangan
        function toggleFields() {
            const keterangan = keteranganSelect.value;

            if (keterangan === 'Hadir') {
                jamMasukContainer.classList.remove('hidden');
                jamKeluarContainer.classList.remove('hidden');
                catatanContainer.classList.add('hidden');

                jamMasukInput.required = true;
                jamKeluarInput.required = true;
                catatanInput.required = false;
            }
            else if (keterangan === 'Sakit' || keterangan === 'Izin') {
                jamMasukContainer.classList.add('hidden');
                jamKeluarContainer.classList.add('hidden');
                catatanContainer.classList.remove('hidden');

                jamMasukInput.required = false;
                jamKeluarInput.required = false;
                catatanInput.required = true;
            }
            else {
                jamMasukContainer.classList.add('hidden');
                jamKeluarContainer.classList.add('hidden');
                catatanContainer.classList.add('hidden');

                jamMasukInput.required = false;
                jamKeluarInput.required = false;
                catatanInput.required = false;
            }
        }

        // Initialize on load
        toggleFields();

        // Add event listener
        keteranganSelect.addEventListener('change', function() {
            clearErrors();
            toggleFields();
        });

        // Form validation
        document.getElementById('absensiForm').addEventListener('submit', function(e) {
            clearErrors();
            const keterangan = keteranganSelect.value;
            let isValid = true;

            // Validate keterangan
            if (!keterangan) {
                showError(keteranganSelect, 'Keterangan harus diisi');
                isValid = false;
            }

            // Validate based on keterangan
            if (keterangan === 'Hadir') {
                if (!jamMasukInput.value) {
                    showError(jamMasukInput, 'Jam masuk harus diisi');
                    isValid = false;
                }
                if (!jamKeluarInput.value) {
                    showError(jamKeluarInput, 'Jam keluar harus diisi');
                    isValid = false;
                }
                if (jamMasukInput.value && jamKeluarInput.value && jamKeluarInput.value <= jamMasukInput.value) {
                    showError(jamKeluarInput, 'Jam keluar harus setelah jam masuk');
                    isValid = false;
                }
            }
            else if (keterangan === 'Sakit' || keterangan === 'Izin') {
                if (!catatanInput.value) {
                    showError(catatanInput, 'Catatan harus diisi');
                    isValid = false;
                }
            }

            // Validate tanggal
            const tanggalInput = document.getElementById('tanggal');
            if (!tanggalInput.value) {
                showError(tanggalInput, 'Tanggal harus diisi');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    title: 'Perhatian!',
                    html: 'Mohon periksa kembali form Anda.<br>Ada beberapa field yang belum diisi dengan benar.',
                    icon: 'warning',
                    confirmButtonColor: '#2563eb',
                    confirmButtonText: 'Mengerti',
                });
            }
        });
    });
</script>
@endsection
