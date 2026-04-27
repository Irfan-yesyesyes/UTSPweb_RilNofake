@extends('layouts.app')

@section('title', 'Pengelolaan')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-blue-400">Daftar Pengelolaan Sistem</h2>
    <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
        <table class="w-full text-left">
            <thead class="bg-gray-700 text-blue-300">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Nama Item</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4">{{ $item }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
