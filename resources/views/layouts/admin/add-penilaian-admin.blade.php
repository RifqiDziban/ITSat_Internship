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
                <form id="formPenilaian" action="{{ route('admin.penilaian.store', $perencanaan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $perencanaan->user->id }}">

                    <!-- Informasi Intern -->
                    <div class="bg-gray-50 p-4 sm:p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Intern</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                <input type="text" value="{{ $perencanaan->user->name }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jobdesk</label>
                                <input type="text" value="{{ $perencanaan->jobdesk }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" readonly>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                                <input type="text" value="{{ $perencanaan->tanggal_mulai }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                                <input type="text" value="{{ $perencanaan->tanggal_akhir }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" readonly>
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
                                                <input type="range" name="nilai_kerjasama" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0" required>
                                                <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Kreativitas -->
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Kreativitas</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-3">
                                                <input type="range" name="nilai_kreativitas" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0" required>
                                                <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Disiplin -->
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Disiplin</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-3">
                                                <input type="range" name="nilai_disiplin" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0" required>
                                                <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Sikap -->
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Sikap</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-3">
                                                <input type="range" name="nilai_sikap" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0" required>
                                                <span class="text-sm font-medium text-gray-700 w-8 text-center nilai-display">0</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Kualitas Kerja -->
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Kualitas Kerja</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-3">
                                                <input type="range" name="nilai_kualitas" min="0" max="20" step="1" class="w-32 sm:w-40 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="0" required>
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
                            <div id="dropzone" class="mt-1 flex justify-center px-3 sm:px-6 pt-4 sm:pt-5 pb-4 sm:pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors duration-300">
                                <div class="space-y-1 text-center">
                                    <svg id="upload-icon" class="mx-auto h-8 w-8 sm:h-12 sm:w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div id="file-info" class="hidden">
                                        <div class="flex items-center justify-center">
                                            <svg id="file-icon" class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <!-- Icon akan diupdate oleh JavaScript -->
                                            </svg>
                                            <div class="ml-2 text-left">
                                                <p id="file-name" class="text-sm font-medium text-gray-900 truncate max-w-xs"></p>
                                                <p id="file-size" class="text-xs text-gray-500"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="upload-text" class="flex text-xs sm:text-sm text-gray-600">
                                        <label for="file_sertifikat" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                            <span>Upload file</span>
                                            <input id="file_sertifikat" name="file_sertifikat" type="file" class="sr-only" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PDF, DOCX, JPG, PNG sampai 5MB</p>
                                </div>
                            </div>

                            <!-- Preview Area -->
                            <div id="preview-container" class="mt-4 hidden">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Preview:</h4>
                                <div class="border rounded-lg p-3 bg-white">
                                    <div id="pdf-preview" class="hidden">
                                        <iframe id="pdf-viewer" class="w-full h-64 border" frameborder="0"></iframe>
                                    </div>
                                    <div id="image-preview" class="hidden">
                                        <img id="preview-image" src="#" alt="Preview" class="max-h-64 mx-auto">
                                    </div>
                                    <div id="docx-preview" class="hidden p-4 bg-gray-50 rounded text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600">Preview tidak tersedia untuk file DOCX</p>
                                    </div>
                                </div>
                                <button id="remove-file" type="button" class="mt-2 text-sm text-red-600 hover:text-red-800">Hapus File</button>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-end">
                        <a href="{{ route('admin.penilaian.index') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">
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
        // ==================== FILE PREVIEW HANDLING ====================
        // Fungsi untuk menampilkan preview file
        function handleFilePreview(file) {
            const fileInfo = document.getElementById('file-info');
            const uploadText = document.getElementById('upload-text');
            const uploadIcon = document.getElementById('upload-icon');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            const fileIcon = document.getElementById('file-icon');
            const previewContainer = document.getElementById('preview-container');

            // Tampilkan info file
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);

            // Set icon berdasarkan tipe file
            setFileIcon(fileIcon, file);

            // Sembunyikan icon upload dan tampilkan info file
            uploadIcon.classList.add('hidden');
            uploadText.classList.add('hidden');
            fileInfo.classList.remove('hidden');

            // Tampilkan preview sesuai tipe file
            showFilePreview(file);

            // Tampilkan container preview
            previewContainer.classList.remove('hidden');
        }

        // Fungsi untuk menampilkan preview berdasarkan tipe file
        function showFilePreview(file) {
            const pdfPreview = document.getElementById('pdf-preview');
            const imagePreview = document.getElementById('image-preview');
            const docxPreview = document.getElementById('docx-preview');

            // Reset semua preview
            pdfPreview.classList.add('hidden');
            imagePreview.classList.add('hidden');
            docxPreview.classList.add('hidden');

            if (file.type === 'application/pdf') {
                // Preview PDF
                const pdfViewer = document.getElementById('pdf-viewer');
                const fileURL = URL.createObjectURL(file);
                pdfViewer.src = fileURL;
                pdfPreview.classList.remove('hidden');
            } else if (file.type.match('image.*')) {
                // Preview Image
                const previewImage = document.getElementById('preview-image');
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                };

                reader.readAsDataURL(file);
                imagePreview.classList.remove('hidden');
            } else if (file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
                    file.name.endsWith('.docx')) {
                // Untuk DOCX kita hanya menampilkan pesan
                docxPreview.classList.remove('hidden');
            }
        }

        // Fungsi untuk mengatur icon berdasarkan tipe file
        function setFileIcon(iconElement, file) {
            let iconPath;

            if (file.type === 'application/pdf') {
                iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />';
            } else if (file.type.match('image.*')) {
                iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />';
            } else if (file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
                    file.name.endsWith('.docx')) {
                iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />';
            } else {
                iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />';
            }

            iconElement.innerHTML = iconPath;
        }

        // Fungsi untuk memformat ukuran file
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Event listener untuk input file
        document.getElementById('file_sertifikat').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                handleFilePreview(e.target.files[0]);
            }
        });

        // Event listener untuk drag and drop
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('file_sertifikat');

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-blue-400', 'bg-blue-50');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-blue-400', 'bg-blue-50');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-blue-400', 'bg-blue-50');

            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                handleFilePreview(e.dataTransfer.files[0]);
            }
        });

        // Event listener untuk tombol hapus file
        document.getElementById('remove-file').addEventListener('click', function() {
            // Reset input file
            fileInput.value = '';

            // Sembunyikan preview dan tampilkan kembali upload area
            document.getElementById('file-info').classList.add('hidden');
            document.getElementById('upload-text').classList.remove('hidden');
            document.getElementById('upload-icon').classList.remove('hidden');
            document.getElementById('preview-container').classList.add('hidden');
        });

        // ==================== EXISTING CODE ====================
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

        document.getElementById('formPenilaian').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            try {
                // Tampilkan loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span class="flex items-center justify-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                `;

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }

                if (data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    window.location.href = data.redirect;
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan data',
                });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    </script>
    @endsection


