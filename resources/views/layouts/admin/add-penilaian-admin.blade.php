@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 sm:py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header Section -->
        <div class="p-3 sm:p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4">
                <div class="flex items-center gap-2 sm:gap-4">
                    <div class="bg-blue-50 p-2 sm:p-3 rounded-full">
                        <svg class="w-6 h-6 sm:w-10 sm:h-10 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M12 4h4a2 2 0 012 2v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2h4z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-2xl font-bold text-gray-800">Tambah Penilaian & Sertifikat</h2>
                        <p class="text-xs sm:text-base text-gray-600 mt-1">Form penilaian dan sertifikat magang intern</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="p-3 sm:p-6">
            <form id="formPenilaian" class="space-y-4 sm:space-y-6">
                @csrf
                <!-- Informasi Intern -->
                <div class="bg-gray-50 p-4 sm:p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Intern</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="nama_nilai" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jobdesk</label>
                            <input type="text" name="" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" id="start_date" name="start_date" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" id="end_date" name="end_date" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Penilaian Kompetensi -->
                <div class="bg-gray-50 p-4 sm:p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Penilaian Kompetensi</h3>
                    <div class="overflow-x-auto -mx-3 sm:mx-0">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Aspek Penilaian</th>
                                    <th scope="col" class="px-4 py-3 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Nilai (0-20)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Kerjasama -->
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Kerjasama</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <input type="range" name="nilai_kerjasama" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Kreativitas -->
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Kreativitas</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <input type="range" name="nilai_kreativitas" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Disiplin -->
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Disiplin</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <input type="range" name="nilai_disiplin" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Sikap -->
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Sikap</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <input type="range" name="nilai_sikap" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Kualitas Kerja -->
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Kualitas Kerja</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <input type="range" name="nilai_kualitas" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Total Penilaian -->
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                                <div class="text-base font-medium text-gray-700">
                                    Total Penilaian
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="text-2xl font-bold text-blue-600" id="totalNilai">0</div>
                                    <div class="text-sm text-gray-500">/ 100</div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-300" id="progressBar" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

             <!-- Informasi Sertifikat -->
                <div class="bg-gray-50 p-3 sm:p-6 rounded-xl">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Sertifikat</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">File Sertifikat</label>
                            <div class="mt-1 flex justify-center px-3 sm:px-6 pt-4 sm:pt-5 pb-4 sm:pb-6 border-2 border-gray-500 border-dashed rounded-lg">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-8 w-8 sm:h-12 sm:w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-xs sm:text-sm text-gray-600">
                                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                            <span>Upload file</span>
                                            <input id="file-upload" name="file_sertifikat" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PDF, JPG, PNG sampai 10MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 justify-end">
                    <a href="{{ route('daftar-penilaian-admin') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        Upload Penilaian & Sertifikat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Script untuk mengupdate nilai range slider dan total
    function updateTotal() {
        let total = 0;
        document.querySelectorAll('input[type="range"]').forEach(input => {
            total += parseInt(input.value);
        });

        // Update total nilai
        document.getElementById('totalNilai').textContent = total;

        // Update progress bar
        const percentage = (total / 100) * 100;
        document.getElementById('progressBar').style.width = percentage + '%';

        // Update warna progress bar berdasarkan nilai
        const progressBar = document.getElementById('progressBar');
        if (total < 50) {
            progressBar.className = 'bg-red-600 h-2.5 rounded-full transition-all duration-300';
        } else if (total < 75) {
            progressBar.className = 'bg-yellow-600 h-2.5 rounded-full transition-all duration-300';
        } else {
            progressBar.className = 'bg-blue-600 h-2.5 rounded-full transition-all duration-300';
        }
    }

    document.querySelectorAll('input[type="range"]').forEach(input => {
        const valueDisplay = input.nextElementSibling;
        input.addEventListener('input', (e) => {
            valueDisplay.textContent = e.target.value;
            updateTotal();
        });
    });

    // AJAX Form Submit
    $(document).ready(function() {
        $('#formPenilaian').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "#",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Penilaian dan sertifikat berhasil diupload',
                        showConfirmButton: false,
                    }).then(function() {
                        window.location.href = "{{ route('daftar-penilaian-admin') }}";
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan saat mengupload data';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: errorMessage
                    });
                }
            });
        });
    });
</script>
@endsection
