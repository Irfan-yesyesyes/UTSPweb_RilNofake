@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center h-[70vh]">
    <div class="bg-gray-800 p-8 rounded-lg shadow-2xl w-96 border border-blue-500">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-400">Selamat Datang</h2>
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="mb-4">
                <label class="block text-sm mb-2">Username</label>
                <input type="text" name="username" class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:border-blue-500 outline-none" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm mb-2">Password</label>
                <input type="password" class="w-full p-2 rounded bg-gray-700 border border-gray-600 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 p-2 rounded font-bold transition">Masuk</button>
        </form>
    </div>
</div>
@endsection
