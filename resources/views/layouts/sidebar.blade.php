<aside class="w-64 h-screen bg-gray-900 text-white fixed shadow-xl z-50">
    <div class="p-6 text-2xl font-bold tracking-wide border-b border-gray-700">
        DaftarHadir
    </div>

    <nav class="mt-4">
        <a href="/dashboard" class="block px-6 py-3 hover:bg-gray-800 hover:text-cyan-400">Dashboard</a>
        <a href="/absensi" class="block px-6 py-3 hover:bg-gray-800 hover:text-cyan-400">Absensi</a>
        <a href="/users" class="block px-6 py-3 hover:bg-gray-800 hover:text-cyan-400">Kelola Users</a>

        <form action="{{ route('logout') }}" method="POST" class="mt-6 px-6">
            @csrf
            <button class="w-full bg-red-600 hover:bg-red-700 py-2 rounded">
                Logout
            </button>
        </form>
    </nav>
</aside>
