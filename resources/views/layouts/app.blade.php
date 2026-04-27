<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiKeDim - @yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        * { transition: all 0.2s ease-in-out; }

        body {
            background-color: #0f172a;
            color: #f1f5f9;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    @include('components.navbar')

    <main class="flex-grow py-10 px-4">
        @yield('content')
    </main>

    @include('components.footer')

    <div id="logoutModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-[60] hidden backdrop-blur-sm">
        <div class="bg-[#1e293b] border border-gray-700 p-8 rounded-3xl max-w-sm w-full mx-4 shadow-2xl">
            <div class="w-12 h-12 bg-red-500/20 text-red-500 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2 text-white">Keluar Sistem?</h3>
            <p class="text-gray-400 text-sm mb-8 leading-relaxed">Sesi Anda akan diakhiri dan Anda harus login kembali untuk mengakses data.</p>
            <div class="flex gap-4">
                <button onclick="closeModal()" class="flex-1 py-3 bg-gray-800 text-white rounded-xl font-semibold hover:bg-gray-700 transition">Batal</button>
                <a href="{{ route('login') }}" class="flex-1 py-3 bg-red-600 text-white text-center rounded-xl font-semibold hover:bg-red-500 transition">Ya, Keluar</a>
            </div>
        </div>
    </div>

    <script>
        function handleLogout() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        window.onclick = function(event) {
            let modal = document.getElementById('logoutModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>
