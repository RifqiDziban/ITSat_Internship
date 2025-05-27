<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="Cache-Control" content="no-store" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Internship ITsat</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/ITsat-Logo.png') }}">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        @vite('resources/css/app.css')

    <style>
        @import url('https://fonts.googleapis.com/css?family=Karla:400,700&display=swap');

        .font-family-karla {
            font-family: karla;
        }

        .bg-sidebar {
            background: #1C2938;
        }

        .cta-btn {
            color: rgb(0, 0, 0);
        }

        .upgrade-btn {
            background: #B6252A;
        }

        .upgrade-btn:hover {
            background: #B6252A;
        }

        .active-nav-link {
        background: #1C2938;
        }

        .nav-item:hover {
            background: #B6252A;
        }

        .account-link:hover {
            background: #B6252A;
        }
    </style> 

</head>

<body class="bg-gray-100 font-family-karla flex">

    @if(Auth::check() && Auth::user()->role === 'user')

    <aside class="relative bg-sidebar h-screen w-72 hidden sm:block shadow-xl">
        <div class="p-6">
            <a href="{{ route('user-dashboard') }}" class="text-white text-3xl font-semibold uppercase hover:text-gray-300 flex items-center justify-center">User</a>
            <button class="w-full bg-white cta-btn font-semibold py-2 mt-5 rounded-br-lg rounded-bl-lg rounded-tr-lg shadow-lg hover:shadow-xl hover:bg-gray-300 flex items-center justify-center">
                <img src="{{ asset('assets/images/ITsat-Logo.png') }}" alt="Logo ITsat" class="w-10 h-10 mr-3">
                Intern ITsat
            </button>
        </div>
        <nav class="text-white text-base font-semibold pt-3">
            <a href="{{ route('user-dashboard') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="{{ route('user-profile') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-user mr-3"></i>
                Profil
            </a>
            <a href="{{ route('user-perencanaan') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-table mr-3"></i>
                Perencanaan
            </a>
            <div x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between text-white py-4 pl-6 pr-6 nav-item focus:outline-none">
                    <div class="flex items-center">
                        <i class="fas fa-blog mr-3"></i> Log Kegiatan
                    </div>
                    <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                </button>
                <div x-show="open" class="pl-12">
                    <a href="{{ route('user-absensi') }}" class="flex items-center text-white py-3 pl-6 nav-item">
                        <i class="fas fa-user-check mr-3"></i> Absensi
                    </a>
                    <a href="{{ route('user-jurnal-kegiatan') }}" class="flex items-center text-white py-3 pl-6 nav-item">
                        <i class="fas fa-book-open mr-3"></i> Jurnal Kegiatan
                    </a>
                </div>
            </div>
            <div x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between text-white py-4 pl-6 pr-6 nav-item focus:outline-none">
                    <div class="flex items-center">
                        <i class="fas fa-chart-bar mr-3"></i> Penilaian
                    </div>
                    <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                </button>
                <div x-show="open" class="pl-12">
                    <a href="{{ route('user-nilai') }}" class="flex items-center text-white py-3 pl-6 nav-item">
                        <i class="fas fa-graduation-cap mr-3"></i> Nilai
                    </a>
                    <a href="{{ route('user-sertifikat') }}" class="flex items-center text-white py-3 pl-6 nav-item">
                        <i class="fas fa-certificate mr-3"></i> Sertifikat
                    </a>
                </div>
            </div>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="absolute w-full bottom-0">
            @csrf
            <button type="submit" class="upgrade-btn active-nav-link text-white flex items-center justify-center py-4 w-full">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </button>
        </form>
    </aside>

    <div class="relative w-full flex flex-col h-screen overflow-y-hidden">
        <header class="w-full items-center bg-white py-2 px-6 hidden sm:flex">
            <div class="w-1/2"></div>
            <div x-data="{ isOpen: false }" class="relative w-1/2 flex justify-end">
                <button @click="isOpen = !isOpen" class="relative z-10 w-12 h-12 rounded-full overflow-hidden border-2 border-gray-400 hover:border-gray-300 focus:border-gray-300 focus:outline-none">
                    <img
                        class="object-cover w-full h-full"
                        src="{{ auth()->user()->profile && auth()->user()->profile->photo_profile
                            ? asset('storage/' . auth()->user()->profile->photo_profile)
                            : 'https://via.placeholder.com/100' }}"
                        alt="Foto {{ auth()->user()->name }}">
                </button>
                <div x-show="isOpen" class="absolute right-0 w-40 bg-white rounded-lg shadow-lg py-2 mt-4 z-50">
                    <a href="{{ route('user-profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white transition rounded-t-lg">
                        <i class="fas fa-user mr-2"></i> Account
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-red-500 hover:text-white transition rounded-b-lg">
                            <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </header>
        <header x-data="{ isOpen: false }" class="w-full bg-sidebar py-5 px-6 sm:hidden">
            <div class="flex items-center justify-between">
                <a href="#" class="flex items-center">
                    <img src="{{ asset('assets/images/ITsat-mobile.png') }}" alt="Logo ITsat" class="w-35 h-15">
                </a>
                <button @click="isOpen = !isOpen" class="text-white text-3xl focus:outline-none">
                    <i x-show="!isOpen" class="fas fa-bars"></i>
                    <i x-show="isOpen" class="fas fa-times"></i>
                </button>
            </div>
            <nav :class="isOpen ? 'flex' : 'hidden'" class="flex flex-col pt-4">
                <a href="{{ route('user-dashboard') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="{{ route('user-profile') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-user mr-3"></i> Profil
                </a>
                <a href="{{ route('user-perencanaan') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-table mr-3"></i> Perencanaan
                </a>
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between text-white py-2 pl-4 pr-6 nav-item focus:outline-none">
                        <div class="flex items-center">
                            <i class="fas fa-blog mr-3"></i> Log Kegiatan
                        </div>
                        <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="open" class="pl-8">
                        <a href="{{ route('user-absensi') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                            <i class="fas fa-user-check mr-3"></i> Absensi
                        </a>
                        <a href="{{ route('user-jurnal-kegiatan') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                            <i class="fas fa-book-open mr-3"></i> Jurnal Kegiatan
                        </a>
                    </div>
                </div>
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between text-white py-2 pl-4 pr-6 nav-item focus:outline-none">
                        <div class="flex items-center">
                            <i class="fas fa-chart-bar mr-3"></i> Penilaian
                        </div>
                        <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="open" class="pl-8">
                        <a href="{{ route('user-nilai') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                            <i class="fas fa-graduation-cap mr-3"></i> Nilai
                        </a>
                        <a href="{{ route('user-sertifikat') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                            <i class="fas fa-certificate mr-3"></i> Sertifikat
                        </a>
                    </div>
                    <a href="/" class="flex items-center text-white py-2 pl-4 nav-item">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Logout
                    </a>
                </div>
            </nav>
        </header>
        <div class="w-full h-screen overflow-x-hidden flex flex-col">
            <main class="w-full flex-grow p-6">
                @yield('content')
            </main>
            <footer class="w-full bg-white text-right p-4">
                <a target="_blank" href="">&copy; 2025 PKL Polinela. All Rights
                    Reserved.</a>
            </footer>
        </div>
    </div>
    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js" integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script>
    @else
    <script>window.location = "/login";</script>
    @endif
</body>


</html>
