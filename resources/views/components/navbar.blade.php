<nav class="bg-blue-800 p-4 shadow-lg flex justify-between items-center">
    <div class="text-xl font-bold">Dikedim</div>
    <div class="space-x-4">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-300">Dashboard</a>
        <a href="{{ route('pengelolaan') }}" class="hover:text-blue-300">Pengelolaan</a>
        <a href="{{ route('profile') }}" class="hover:text-blue-300">Profile</a>
        <a href="{{ route('login') }}" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</a>
    </div>
</nav>
