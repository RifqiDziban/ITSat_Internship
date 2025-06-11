<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Internship ITsat</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/ITsat-Logo.png') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    @vite('resources/css/app.css')
    <style>
        @import url('https://fonts.googleapis.com/css?family=Karla:400,700&display=swap');
        .font-family-karla { font-family: karla; }
        .bg-sidebar { background: #1C2938; }
        .cta-btn { color: rgb(0, 0, 0); }
        .upgrade-btn { background: #B6252A; }
        .upgrade-btn:hover { background: #B6252A; }
        .active-nav-link { background: #1C2938; }
        .nav-item:hover { background: #B6252A; }
        .account-link:hover { background: #B6252A; }
        .mobile-menu { display: none; }
        .mobile-menu.active { display: flex; }
        .profile-dropdown { display: none; }
        .profile-dropdown.active { display: block; }
        .nav-item.active { background: #B6252A; }
    </style>
</head>
<body class="bg-gray-100 font-family-karla flex">
    @if(Auth::check() && Auth::user()->role === 'admin')
    <aside class="relative bg-sidebar h-screen w-72 hidden sm:block shadow-xl">
        <div class="p-6">
            <a href="{{ route('admin-dashboard') }}" class="text-white text-3xl font-semibold uppercase hover:text-gray-300 flex items-center justify-center">Admin</a>
            <button class="w-full bg-white cta-btn font-semibold py-2 mt-5 rounded-br-lg rounded-bl-lg rounded-tr-lg shadow-lg hover:shadow-xl hover:bg-gray-300 flex items-center justify-center">
                <img src="{{ asset('assets/images/ITsat-Logo.png') }}" alt="Logo ITsat" class="w-10 h-10 mr-3">
                Intern ITsat
            </button>
        </div>
        <nav class="text-white text-base font-semibold pt-3">
            <a href="{{ route('admin-dashboard') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="{{ route('profile-admin') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-user mr-3"></i>
                Profil
            </a>
            <a href="{{ route('admin-daftar-perencanaan') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-table mr-3"></i>
                Daftar Perencanaan
            </a>
            <a href="{{ route('admin-daftar-absensi') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-user-check mr-3"></i>
                Daftar Absensi
            </a>
            <a href="{{ route('admin-daftar-jurnal-kegiatan') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-book-open mr-3"></i>
                Daftar Log Kegiatan
            </a>
            <a href="{{ route('admin-daftar-karya-magang') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-upload mr-3"></i>
                Daftar Laporan
            </a>
            <a href="{{ route('admin-daftar-user') }}" class="flex items-center text-white py-4 pl-6 nav-item">
                <i class="fas fa-users mr-3"></i>
                Data Users
            </a>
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
            <div class="w-1/2 flex items-center">
                 <span id="currentTime" class="text-gray-900 text-sm ml-4"></span>
            </div>
            <div class="relative w-1/2 flex justify-end">
                <button id="profileBtn" class="relative z-10 w-12 h-12 rounded-full overflow-hidden border-2 border-gray-400 hover:border-gray-300 focus:border-gray-300 focus:outline-none">
                    <img
                        class="object-cover w-full h-full"
                        src="{{ auth()->user()->profile && auth()->user()->profile->photo_profile
                            ? asset('storage/' . auth()->user()->profile->photo_profile)
                            : 'https://via.placeholder.com/100' }}"
                        alt="Foto {{ auth()->user()->name }}">
                </button>
                <div id="profileDropdown" class="profile-dropdown absolute right-0 w-40 bg-white rounded-lg shadow-lg py-2 mt-16 z-50 transform -translate-y-2">
                    <a href="{{ route('profile-admin') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white transition rounded-t-lg">
                        <i class="fas fa-user mr-2"></i> Account
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-red-500 hover:text-white transition rounded-b-lg">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <header class="w-full bg-sidebar py-5 px-6 sm:hidden">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin-dashboard') }}" class="flex items-center">
                    <img src="{{ asset('assets/images/ITsat-Logo.png') }}" alt="Logo ITsat" class="w-15 h-15">
                </a>
                <button id="mobileMenuBtn" class="text-white text-3xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <nav id="mobileMenu" class="mobile-menu flex-col pt-4">
                <a href="{{ route('admin-dashboard') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="{{ route('profile-admin') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-user mr-3"></i> Profil
                </a>
                <a href="{{ route('admin-daftar-perencanaan') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-table mr-3"></i> Daftar Perencanaan
                </a>
                <a href="{{ route('admin-daftar-absensi') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-user-check mr-3"></i> Daftar Absensi
                </a>
                <a href="{{ route('admin-daftar-jurnal-kegiatan') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-book-open mr-3"></i> Daftar Log Kegiatan
                </a>
                <a href="{{ route('admin-daftar-karya-magang') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-upload mr-3"></i> Daftar Laporan
                </a>
                <a href="{{ route('admin-daftar-user') }}" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-users mr-3"></i>
                    Data Users
                </a>
                <a href="/" class="flex items-center text-white py-2 pl-4 nav-item">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </a>
            </nav>
        </header>
        <div class="w-full h-screen overflow-x-hidden flex flex-col">
            <main class="w-full flex-grow p-6">
                @yield('content')
            </main>
            <footer class="w-full bg-white text-right p-4">
                <a target="_blank" href="" class="text-sm">&copy; 2025 PKL Polinela. All Rights
                    Reserved.</a>
            </footer>
        </div>
    </div>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js" integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script>
    <!-- Font SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- MomentJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

    <script>
        $(document).ready(function() {
            // Mobile Menu Toggle
            $('#mobileMenuBtn').click(function() {
                $('#mobileMenu').toggleClass('active');
                $(this).find('i').toggleClass('fa-bars fa-times');
            });

            // Profile Dropdown Toggle
            $('#profileBtn').click(function(e) {
                e.stopPropagation();
                $('#profileDropdown').toggleClass('active');
            });

            // Close dropdown when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest('#profileBtn, #profileDropdown').length) {
                    $('#profileDropdown').removeClass('active');
                }
            });

            // Close mobile menu when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest('#mobileMenuBtn, #mobileMenu').length) {
                    $('#mobileMenu').removeClass('active');
                    $('#mobileMenuBtn i').removeClass('fa-times').addClass('fa-bars');
                }
            });

            // Active Link Handler
            function setActiveLink() {
                const currentPath = window.location.pathname;
                $('.nav-item').removeClass('active');
                $('.nav-item[href="' + currentPath + '"]').addClass('active');
            }
            setActiveLink();

             // Function to update current time
            function updateCurrentTime() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                $('#currentTime').text('Waktu Saat Ini : ' + hours + ':' + minutes + ':' + seconds);
            }

            // Update time immediately and then every second
            updateCurrentTime();
            setInterval(updateCurrentTime, 1000);

        });
    </script>
    @yield('scripts')
    @else
    <script>window.location = "/login";</script>
    @endif
</body>
</html>

