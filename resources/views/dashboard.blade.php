@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="bg-blue-900/30 p-8 rounded-2xl border border-blue-800/50 mb-8 backdrop-blur-sm shadow-xl">
        <h1 class="text-3xl font-bold text-white">
            Halo, <span class="text-accent-name">{{ $username }}</span>! 👋
        </h1>
        <p class="text-gray-400 mt-2 italic">Selamat datang kembali di sistem manajemen aset digital DiKeDim.</p>
    </div>

    <div class="flex items-center gap-3 mb-6">
        <div class="w-1 h-6 bg-pink-500 rounded-full"></div>
        <h2 class="text-xl font-semibold text-accent-title font-mono uppercase tracking-widest">
            LOG AKTIVITAS TERAKHIR
        </h2>
    </div>

    <div class="grid gap-4">
        @foreach($activities as $act)
            <div class="bg-gray-800/40 p-5 rounded-2xl border border-white/5 flex justify-between items-center hover:bg-gray-800/60 transition-all hover:scale-[1.01] group">
                <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full {{ $act['status'] == 'Selesai' ? 'bg-blue-400' : 'bg-yellow-400' }}"></div>

                    <div>
                        <p class="font-bold text-gray-100 group-hover:text-blue-400 transition-colors">{{ $act['title'] }}</p>
                        <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-wider font-mono">{{ $act['date'] }}</p>
                    </div>
                </div>

                <span class="px-4 py-1.5 bg-gray-900/50 text-[10px] font-black rounded-lg border border-white/10 uppercase tracking-tighter {{ $act['status'] == 'Selesai' ? 'text-blue-400' : 'text-yellow-500' }}">
                    {{ $act['status'] }}
                </span>
            </div>
        @endforeach
    </div>
</div>
@endsection
