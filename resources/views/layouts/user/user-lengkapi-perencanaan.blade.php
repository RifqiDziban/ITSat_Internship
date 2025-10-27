@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-xl font-semibold">{{ $perencanaan ? 'Edit Perencanaan Magang' : 'Lengkapi Perencanaan Magang' }}</h2>
        <form action="{{ $perencanaan ? route('user.perencanaan.update', $perencanaan->id) : route('user.perencanaan.store') }}" method="POST" id="perencanaanForm">
            @csrf
            @if($perencanaan)
                @method('PUT')
            @endif

            <div class="mt-8 mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" id="nama" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 bg-gray-100" value="{{ auth()->user()->name }}" disabled>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Jobdesk (Pilih 1-5)</label>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @php
                        $jobdesks = [
                            'IT Support', 'IT Operation', 'Full Stack Developer',
                            'Web Developer', 'Mobile Developer', 'Data Science',
                            'Data Analyst', 'System Analyst', 'UI/UX', 'IT Enterprise','IT Governance'
                        ];
                        $selectedJobdesks = $perencanaan ? json_decode($perencanaan->jobdesk) : [];
                    @endphp

                    @foreach ($jobdesks as $job)
                        <div class="flex items-center">
                            <input type="checkbox" id="jobdesk_{{ $loop->index }}" name="jobdesk[]" value="{{ $job }}"
                                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded jobdesk-checkbox"
                                {{ in_array($job, old('jobdesk', $selectedJobdesks)) ? 'checked' : '' }}>
                            <label for="jobdesk_{{ $loop->index }}" class="ml-2 block text-sm text-gray-700">
                                {{ $job }}
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('jobdesk')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                @error('jobdesk.*')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <span id="jobdesk-error" class="text-red-500 text-sm hidden">Pilih minimal 1 dan maksimal 5 jobdesk</span>
            </div>

            <div class="mb-4">
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ old('tanggal_mulai', $perencanaan->tanggal_mulai ?? '') }}" required>
            </div>

            <div class="mb-4">
                <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm py-2 px-3" value="{{ old('tanggal_akhir', $perencanaan->tanggal_akhir ?? '') }}" required>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('user-perencanaan') }}" class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition duration-300">Batal</a>
                <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition duration-300">
                    {{ $perencanaan ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
        $(document).ready(function () {
            // Add event listener to checkboxes
            $('.jobdesk-checkbox').change(function() {
                const selectedCount = $('.jobdesk-checkbox:checked').length;
                const errorElement = $('#jobdesk-error');

                if (selectedCount > 5) {
                    errorElement.removeClass('hidden');
                    // Uncheck the last checked box
                    $(this).prop('checked', false);

                    // Show SweetAlert notification
                    Swal.fire({
                        title: 'Perhatian!',
                        text: 'Mohon pilih 1-5 jobdesk.',
                        icon: 'warning',
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'Oke'
                    });
                } else if (selectedCount < 1) {
                    errorElement.removeClass('hidden');
                } else {
                    errorElement.addClass('hidden');
                }
            });

            $('#perencanaanForm').on('submit', function (e) {
                e.preventDefault();

                $('input, select').removeClass('border-red-500');
                $('span.text-red-500').remove();

                let formData = new FormData(this);
                let actionUrl = $(this).attr('action');
                let isValid = true;

                // Validate jobdesk selection
                const selectedJobdesks = $('input[name="jobdesk[]"]:checked').length;
                if (selectedJobdesks < 1 || selectedJobdesks > 5) {
                    isValid = false;
                    $('#jobdesk-error').removeClass('hidden');

                    Swal.fire({
                        title: 'Perhatian!',
                        text: 'Mohon pilih 1-5 jobdesk.',
                        icon: 'warning',
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'Oke'
                    });
                } else {
                    $('#jobdesk-error').addClass('hidden');
                }

                // Date validation
                const tanggalMulai = $('#tanggal_mulai').val();
                const tanggalAkhir = $('#tanggal_akhir').val();

                if (tanggalMulai === "") {
                    isValid = false;
                    $('#tanggal_mulai').addClass('border-red-500');
                    $('#tanggal_mulai').after('<span class="text-red-500 text-sm">Tanggal mulai harus diisi</span>');
                }

                if (tanggalAkhir === "") {
                    isValid = false;
                    $('#tanggal_akhir').addClass('border-red-500');
                    $('#tanggal_akhir').after('<span class="text-red-500 text-sm">Tanggal selesai harus diisi</span>');
                }

                // Check if end date is before start date or same date
                if (tanggalMulai && tanggalAkhir) {
                    const startDate = new Date(tanggalMulai);
                    const endDate = new Date(tanggalAkhir);

                    if (endDate < startDate) {
                        isValid = false;
                        $('#tanggal_akhir').addClass('border-red-500');
                        $('#tanggal_akhir').after('<span class="text-red-500 text-sm">Tanggal selesai harus setelah tanggal mulai</span>');

                        Swal.fire({
                            title: 'Perhatian!',
                            text: 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                            icon: 'warning',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Oke'
                        });
                    } else if (endDate.getTime() === startDate.getTime()) {
                        isValid = false;
                        $('#tanggal_akhir').addClass('border-red-500');
                        $('#tanggal_akhir').after('<span class="text-red-500 text-sm">Tanggal selesai tidak boleh sama dengan tanggal mulai</span>');

                        Swal.fire({
                            title: 'Perhatian!',
                            text: 'Tanggal selesai tidak boleh sama dengan tanggal mulai.',
                            icon: 'warning',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Oke'
                        });
                    }
                }

                if (!isValid) {
                    if (selectedJobdesks < 1 || selectedJobdesks > 5) {
                        return; // Already showed the jobdesk error
                    }
                    return;
                }

                $.ajax({
                    url: actionUrl,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function () {
                        Swal.fire({
                            title: '{{ $perencanaan ? "Berhasil!" : "Berhasil!" }}',
                            text: 'Perencanaan magang berhasil disimpan.',
                            icon: 'success',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Oke',
                            timerProgressBar: true
                        }).then(() => {
                            window.location.href = '{{ route("user-perencanaan") }}';
                        });
                    },
                    error: function (xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            // Handle other validation errors from server
                            const errors = xhr.responseJSON.errors;
                            for (const field in errors) {
                                if (errors[field][0]) {
                                    errorMessage = errors[field][0];
                                    break;
                                }
                            }
                        }

                        Swal.fire({
                            title: 'Gagal!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonColor: '#dc2626',
                            confirmButtonText: 'Tutup'
                        });
                    }
                });
            });
        });
    </script>
</div>
@endsection
