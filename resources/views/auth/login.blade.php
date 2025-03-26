<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship-ITsat</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="flex min-h-screen w-full flex-wrap items-stretch bg-white dark:bg-gray-800 max-md:pb-20 max-md:pt-32">
        <div class="grow md:flex md:w-1/2 md:flex-col md:items-center md:justify-center md:py-20">
            <div class="w-full px-4 text-center text-xs lg:w-1/2">
                <h1 class="mb-8 text-3xl font-bold text-gray-800 dark:text-white">Hi, Interns!</h1>
                <p class="mb-6 text-gray-600 dark:text-gray-400">Please login to continue</p>

                <form class="flex flex-col gap-6" action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    <div class="relative">
                        <label class="flex cursor-pointer items-center gap-2 text-xs font-medium leading-none text-gray-700 dark:text-gray-200 mb-3" for="email">
                            <span>Email</span>
                        </label>
                        <input id="email" name="email" class="block w-full px-4 py-3 border border-gray-300 bg-gray-100 text-gray-800 placeholder-gray-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 transition-colors focus:border-indigo-500 focus:outline-0 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-500" type="email" placeholder="Your email" required>
                    </div>

                    <div class="relative">
                        <label class="flex cursor-pointer items-center gap-2 text-xs font-medium leading-none text-gray-700 dark:text-gray-200 mb-3" for="password">
                            <span>Password</span>
                        </label>
                        <div class="relative">
                            <input id="password" name="password" class="block w-full px-4 py-3 border border-gray-300 bg-gray-100 text-gray-800 placeholder-gray-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 transition-colors focus:border-indigo-500 focus:outline-0 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-500" type="password" placeholder="Your password" required>
                            <button class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer" type="button" id="togglePassword">
                                <svg id="eyeOpen" class="w-5 hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path>
                                </svg>
                                <svg id="eyeClosed" class="w-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"></path>
                                    <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"></path>
                                    <path d="M3 3l18 18"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="my-2 flex justify-between gap-2">
                        <div class="grow">
                            <div class="relative">
                                <label class="flex cursor-pointer items-center gap-2 text-xs font-medium leading-none text-gray-700 dark:text-gray-200" for="remember">
                                    <input id="remember" name="remember" class="peer rounded border-gray-300 dark:border-gray-600 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-500" type="checkbox">
                                    <span>Remember me</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    @if (session('gagal'))
                        <p class="text-sm text-red-500">{{ session('gagal') }}</p>
                    @endif

                    <button class="lqd-btn group inline-flex items-center justify-center gap-1.5 font-medium rounded-full transition-all hover:-translate-y-0.5 hover:shadow-xl lqd-btn-primary bg-indigo-600 text-white hover:bg-indigo-500 focus-visible:bg-indigo-700 focus-visible:shadow-indigo-300/10 px-5 py-3" type="submit">
                        Login
                    </button>

                    <p class="text-sm font-light text-gray-500 dark:text-gray-400">Belum punya akun? <a class="font-medium text-indigo-600 hover:underline dark:text-indigo-500" href="{{ url('/register') }}">Daftar</a></p>
                </form>
            </div>
        </div>

        <div class="hidden flex-col justify-center overflow-hidden bg-cover bg-center md:flex md:w-1/2" style="background-image: url(https://img.freepik.com/free-vector/gray-neural-network-illustration_53876-78764.jpg?size=626&ext=jpg)">
            <img class="translate-x-[20%] rounded-[36px] shadow-[0_24px_88px_rgba(0,0,0,0.55)]" src="{{ asset('assets/images/interns.jpg') }}" alt="img-login">
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            } else {
                passwordField.type = 'password';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
