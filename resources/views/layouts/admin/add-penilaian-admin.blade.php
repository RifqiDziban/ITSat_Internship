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
                <div class="bg-gray-50 p-3 sm:p-6 rounded-xl">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Informasi Intern</h3>
                    <div class="grid grid-cols-1 gap-3 sm:gap-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Nama Intern</label>
                            <select name="intern_id" class="w-full border border-gray-500 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base">
                                <option value="">Pilih Intern</option>
                                <option value="1">#</option>
                                <option value="2">#</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Penilaian Kompetensi -->
                <div class="bg-gray-50 p-3 sm:p-6 rounded-xl">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Penilaian Kompetensi</h3>
                    <div class="overflow-x-auto -mx-3 sm:mx-0">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aspek Penilaian</th>
                                    <th scope="col" class="px-3 sm:px-4 py-2 sm:py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Disiplin -->
                                <tr>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">Disiplin</td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <input type="range" name="nilai_disiplin" min="0" max="100" class="w-24 sm:w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-xs sm:text-sm font-medium text-gray-700 w-8 sm:w-12 text-center">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Kerjasama -->
                                <tr>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">Kerjasama</td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <input type="range" name="nilai_kerjasama" min="0" max="100" class="w-24 sm:w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-xs sm:text-sm font-medium text-gray-700 w-8 sm:w-12 text-center">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Inisiatif -->
                                <tr>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">Inisiatif</td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <input type="range" name="nilai_inisiatif" min="0" max="100" class="w-24 sm:w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-xs sm:text-sm font-medium text-gray-700 w-8 sm:w-12 text-center">0</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Kualitas Kerja -->
                                <tr>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">Kualitas Kerja</td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <input type="range" name="nilai_kualitas" min="0" max="100" class="w-24 sm:w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0">
                                            <span class="text-xs sm:text-sm font-medium text-gray-700 w-8 sm:w-12 text-center">0</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Total Penilaian -->
                        <div class="mt-4 p-3 sm:p-4 bg-blue-50 rounded-lg">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-4">
                                <div class="text-sm sm:text-base font-medium text-gray-700">
                                    Total Penilaian
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="text-2xl sm:text-3xl font-bold text-blue-600" id="totalNilai">0</div>
                                    <div class="text-sm sm:text-base text-gray-500">/ 400</div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="w-full bg-gray-200 rounded-full h-2 sm:h-2.5">
                                    <div class="bg-blue-600 h-2 sm:h-2.5 rounded-full transition-all duration-300" id="progressBar" style="width: 0%"></div>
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
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Nama</label>
                            <input type="text" name="nama_sertifikat" class="w-full border border-gray-500 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" class="w-full border border-gray-500 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Status</label>
                            <select name="status" class="w-full border border-gray-500 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base">
                                <option value="">Pilih Status</option>
                                <option value="active">Selesai</option>
                                <option value="expired">Pending</option>
                            </select>
                        </div>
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

                <!-- Catatan -->
                <div class="bg-gray-50 p-3 sm:p-6 rounded-xl">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Catatan</h3>
                    <div>
                        <textarea name="catatan" rows="4" class="w-full border border-gray-500 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 justify-end">
                    <a href="{{ route('daftar-penilaian-admin') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2 border border-gray-500 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200 text-center text-sm sm:text-base">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm sm:text-base">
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
        const percentage = (total / 400) * 100;
        document.getElementById('progressBar').style.width = percentage + '%';
        
        // Update warna progress bar berdasarkan nilai
        const progressBar = document.getElementById('progressBar');
        if (percentage < 50) {
            progressBar.className = 'bg-red-600 h-2 sm:h-2.5 rounded-full transition-all duration-300';
        } else if (percentage < 75) {
            progressBar.className = 'bg-yellow-600 h-2 sm:h-2.5 rounded-full transition-all duration-300';
        } else {
            progressBar.className = 'bg-blue-600 h-2 sm:h-2.5 rounded-full transition-all duration-300';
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