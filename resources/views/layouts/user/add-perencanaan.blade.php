@extends('components.user-layout')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h2 class="text-2xl font-semibold mb-6">Add Perencanaan Magang</h2>
            <form id="formPerencanaan" data-url="{{ route('user.perencanaan.store') }}">
                @csrf
                <div class="mb-2 py-2">
                    <label for="nama" class="block text-sm font-medium">Nama</label>
                    <input type="text" id="nama" name="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ auth()->user()->name }}" disabled>
                </div>

                <div class="mb-2 py-2">
                    <label for="jobdesk" class="block text-sm font-medium">Jobdesk</label>
                    <select name="jobdesk" id="jobdesk" class="mt-1 block w-full border rounded-md p-2">
                        <option value="">-- Pilih Jobdesk --</option>
                        <option value="IT Support">IT Support</option>
                        <option value="IT Operation">IT Operation</option>
                        <option value="Full Stack Developer">Full Stack Developer</option>
                        <option value="Web Developer">Web Developer</option>
                        <option value="Mobile Developer">Mobile Developer</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Data Analyst">Data Analyst</option>
                        <option value="System Analyst">System Analyst</option>
                        <option value="UI/UX">UI/UX</option>
                    </select>
                </div>

                <div class="mb-2 py-2">
                    <label for="tanggal_mulai" class="block text-sm font-medium">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="mt-1 block w-full border rounded-md p-2" required>
                </div>

                <div class="mb-2 py-2">
                    <label for="tanggal_akhir" class="block text-sm font-medium">Tanggal Selesai</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="mt-1 block w-full border rounded-md p-2" required>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <a href="{{ route('perencanaan-user') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300">Batal</a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('formPerencanaan');
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
        
                    const url = form.getAttribute('data-url');
                    const formData = new FormData(form);
        
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal menyimpan data');
                        return response.json();
                    })
                    .then(data => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#1D4ED8'
                        }).then(() => {
                            window.location.href = "{{ route('perencanaan-user') }}";
                        });
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: error.message,
                            confirmButtonColor: '#DC2626'
                        });
                    });
                });
            });
        </script>
        
    </div>
@endsection
