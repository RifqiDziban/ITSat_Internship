<!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body>
        <section class="flex flex-col items-center mt-20">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 sm:p-8">
                    @if(session('success'))
                        <div class="p-4 mb-4 text-sm text-green-800 bg-green-200 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <h1 class="text-xl text-center font-bold leading-tight tracking-tight text-gray-900">
                        Daftar Akun Baru
                    </h1>

                    <form class="space-y-4" action="{{ route('registration.submit') }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nama</label>
                            <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5" required>
                        </div>
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900">E-mail</label>
                            <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5" required>
                        </div>
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                            <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5" required>
                        </div>
                        <div>
                            <label for="role" class="block mb-2 text-sm font-medium text-gray-900">Role</label>
                            <select name="role" id="role" class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 rounded-lg text-sm px-5 py-2.5">
                            Register
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </body>

    </html>
