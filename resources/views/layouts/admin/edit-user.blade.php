@extends('components.admin-layout')

@section('content')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-center mb-6">Edit User</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $user->name }}" placeholder="Nama" class="w-full px-4 py-2 mb-4 border rounded-md">
        <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" class="w-full px-4 py-2 mb-4 border rounded-md">

        <select name="role" class="w-full px-4 py-2 mb-4 border rounded-md">
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
        </select>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700">Password Baru (Opsional)</label>
            <input type="password" name="password" id="password" class="mt-1 p-2 w-full border rounded-md">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Update User</button>
        <a href="{{ route('users.index') }}" class="bg-red-500 text-white px-10 py-2 rounded-md">Batal</a>
    </form>
</div>

@endsection
