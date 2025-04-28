@extends('components.admin-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Absensi</h2>
        <p class="text-sm sm:text-base text-gray-600 mb-6">Data Kehadiran</p>
        <form action="{{ route('update-absensi-admin', $absensi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div class="grid sm:grid-cols-3 grid-cols-1 gap-6">
                    <div>
                        <label for="kehadiran" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Keterangan</label>
                        <select name="keterangan" id="kehadiran" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3">
                            <option value="Hadir" {{ $absensi->keterangan == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Sakit" {{ $absensi->keterangan == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Izin" {{ $absensi->keterangan == 'Izin' ? 'selected' : '' }}>Izin</option>
                        </select>
                    </div>
                    <div>
                        <label for="jam_masuk" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_masuk', $absensi->jam_masuk) }}">
                    </div>
                    <div>
                        <label for="jam_keluar" class="text-xs xs:text-sm font-medium text-gray-700 mb-1 block">Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="jam_keluar" class="h-[50px] rounded-[5px] text-xs xs:text-sm border border-[#D1D5DB] w-full px-3" value="{{ old('jam_keluar', $absensi->jam_keluar) }}">
                    </div>
                </div>
                <div class="relative h-12 pt-3 mb-4">
                    <input type="date" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full pl-10 p-5" name="tanggal" value="{{ old('tanggal', $absensi->tanggal) }}">
                </div>
                <div class="flex pt-5 justify-end gap-2">
                    <a href="{{ route('absensi-admin', ['userId' => $absensi->user_id]) }}">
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('addUserForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    // validasi gagal
                    return response.json().then(data => {
                        throw data;
                    });
                }
                return response.json();
            })
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "{{ route('users.index') }}";
                });
            })
            .catch(error => {
                // Kalau error validasi
                let messages = '';
                if (error.errors) {
                    Object.values(error.errors).forEach(function(msgArray) {
                        msgArray.forEach(function(msg) {
                            messages += msg + '<br>';
                        });
                    });
                } else {
                    messages = 'Terjadi kesalahan.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    html: messages
                });
            });
    });
</script>
@endsection
