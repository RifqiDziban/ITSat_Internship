@extends('components.reviewer-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Log</h2>
                    <p class="text-gray-500 mt-1">Monitoring dan Kelola Log Kegiatan Magang</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="relative">
                        <input type="text"
                                placeholder="Cari Mahasiswa"
                                class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none"
                                id="searchInput">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                            No
                        </th>
                        <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama
                        </th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Detail
                        </th>
                    </tr>
                </thead>
                <tbody id="logTableBody" class="bg-white divide-y divide-gray-200">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full object-cover"
                                            src="{{ $user->profile ? asset('storage/' . $user->profile->photo_profile) : 'https://via.placeholder.com/100' }}"
                                            alt="User Photo">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <a href="{{ route('reviewer.v-data-jurnal-kegiatan', $user->id) }}" class="text-red-600 hover:text-red-900">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Search functionality with debounce (using jQuery)
        let searchTimer;

        $('#searchInput').on('input', function() {
            clearTimeout(searchTimer);
            const searchValue = $(this).val().toLowerCase();

            searchTimer = setTimeout(() => {
                $('#logTableBody tr').each(function() {
                    const row = $(this);
                    const name = row.find('td:nth-child(2) .text-sm.font-medium').text().toLowerCase();
                    const email = row.find('td:nth-child(2) .text-sm.text-gray-500').text().toLowerCase();

                    if (name.includes(searchValue) || email.includes(searchValue)) {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
            }, 300); // 300ms debounce delay
        });

        // Initial display: ensure all rows are visible (they should be by default, but this can help if initial state is different)
        $('#logTableBody tr').show();
    });
</script>
@endsection
