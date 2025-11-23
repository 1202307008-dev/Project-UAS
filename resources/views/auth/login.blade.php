<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen">

<div class="bg-gray-800 p-8 rounded-xl shadow w-96 text-white">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

    @if(session('error'))
        <div class="bg-red-600 p-2 rounded mb-3 text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <label>Email</label>
        <input type="email" name="email" class="w-full p-2 rounded bg-gray-700 mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="w-full p-2 rounded bg-gray-700 mb-4" required>

        <button class="w-full bg-purple-600 p-2 rounded font-bold hover:bg-purple-700">
            Login
        </button>

        <p class="text-center mt-4">
            Belum punya akun? <a href="/register" class="text-blue-400">Register</a>
        </p>
    </form>
</div>

</body>
</html>
