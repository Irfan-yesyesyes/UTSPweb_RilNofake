@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-lg text-center border-t-4 border-blue-600">
    <div class="w-24 h-24 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-bold">
        {{ substr($username, 0, 1) }}
    </div>
    <h2 class="text-2xl font-bold italic">{{ $username }}</h2>
    <p class="text-blue-400 mb-6">Tukang Barang</p>
    <div class="grid grid-cols-2 gap-4 text-left">
        <div class="bg-gray-900 p-3 rounded">
            <p class="text-xs text-gray-500">Nama</p>
            <p>Budi pekerti</p>
        </div>
        <div class="bg-gray-900 p-3 rounded">
            <p class="text-xs text-gray-500">Status</p>
            <p>Aktif</p>
        </div>
    </div>
</div>
@endsection
