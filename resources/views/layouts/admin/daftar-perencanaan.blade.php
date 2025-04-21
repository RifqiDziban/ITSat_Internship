@extends('components.admin-layout')

@section('content')
<div id="modalDetail" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl max-w-lg w-full">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Detail Perencanaan</h3>
            <button onclick="closeModal('modalDetail')" class="text-gray-500 hover:text-gray-800">&times;</button>
        </div>
        <div class="px-6 py-4">
            <div class="mb-4">
                <p class="text-sm text-gray-600">Nama:</p>
                <p class="font-medium text-gray-800">Rifqi Dziban</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Email:</p>
                <p class="font-medium text-gray-800">tom.cook@example.com</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Fee:</p>
                <p class="font-medium text-gray-800">-</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Jobdesc:</p>
                <p class="font-medium text-gray-800">IT Support</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Periode Magang:</p>
                <p class="font-medium text-gray-800">03/03/2025 sd 20/07/2025</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 text-right">
            <button onclick="closeModal('modalDetail')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm">Tutup</button>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Perencanaan</h2>
            <p class="text-gray-500 mt-1">Kelola Perencanaan Mahasiswa Magang.</p>
            </div>
        </div>
        
        <div class="mt-6 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-grow">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
            </div>
                <input type="text" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg w-full " placeholder="Search users...">
            </div>
            <div>
            <select class="border border-gray-300 rounded-lg px-4 py-2  w-full sm:w-auto">
                <option value="">All Jobdesc</option>
                <option value="IT Support">IT Support</option>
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
        </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nama
                    </th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Jobdesc
                    </th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Periode Magang
                    </th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Actions
                    </th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <img class="h-10 w-10 rounded-full object-cover" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Rifqi Dziban</div>
                                    <div class="text-sm text-gray-500">tom.cook@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-center text-gray-900">IT Support</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-center  text-gray-900">03/03/2025 sd 20/07/2025</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="#" class="text-green-600 hover:text-green-900 mr-3" onclick="openModal('modalDetail')">Detail</a>
                            <a href="{{ route('edit-perencanaan') }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between flex-col sm:flex-row">
                <div class="mb-4 sm:mb-0">
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium">1</span> to <span class="font-medium">5</span> of <span class="font-medium">24</span> results
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Previous</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                        </a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-indigo-50 text-sm font-medium text-indigo-600 hover:bg-indigo-100">
                        1
                        </a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                        2
                        </a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                        3
                        </a>
                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                        ...
                        </span>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                        5
                        </a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Next</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
    
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>
</div>
@endsection
