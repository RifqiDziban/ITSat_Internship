@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Perencanaan Magang</h2>

        <form>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
                    <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Masukkan nama mahasiswa" value="Rifqi Dziban">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Mahasiswa</label>
                    <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Masukkan email" value="tom.cook@example.com">
                </div>

                <div>
                    <label for="jobdesc" class="block text-sm font-medium text-gray-700">Jobdesc</label>
                    <select id="jobdesc" name="jobdesc" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Pilih Jobdesc</option>
                        <option value="IT Support" selected>IT Support</option>
                        <option value="IT Operation">IT Operation</option>
                        <option value="Full Stuck Developer">Full Stuck Developer</option>
                        <option value="Web Developer">Web Developer</option>
                        <option value="Mobile Developer">Mobile Developer</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Data Analyst">Data Analyst</option>
                        <option value="System Analyst">System Analyst</option>
                        <option value="UI/UX">UI/UX Design</option>
                    </select>
                </div>

                <div>
                    <label for="fee" class="block text-sm font-medium text-gray-700">Fee (Rp)</label>
                    <input type="number" id="fee" name="fee" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: 2000000" value="2000000" min="0">
                </div>

                <div class="flex gap-4 col-span-2">
                    <div class="w-1/2">
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="2025-03-03">
                    </div>
                    <div class="w-1/2">
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="2025-07-20">
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('daftar-perencanaan') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('#editPerencanaanForm').on('submit', function (e) {
                e.preventDefault();
    
                const formData = {
                    nama: $('#nama').val(),
                    email: $('#email').val(),
                    jobdesc: $('#jobdesc').val(),
                    fee: $('#fee').val(),
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val(),
                };
    
                $.ajax({
                    type: 'POST',
                    url: '/admin/daftar-perencanaan/edit',
                    data: formData,
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data perencanaan berhasil diperbarui.',
                            confirmButtonColor: '#6366f1',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                        });
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan saat memperbarui data!',
                        });
                    }
                });
            });
        });
    </script>
</div>

@endsection