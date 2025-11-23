<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen">

<div class="bg-gray-800 p-8 rounded-xl shadow w-96 text-white">
    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

    <form method="POST" action="/register">
        @csrf
        <label>Nama</label>
        <input type="text" name="name" class="w-full p-2 rounded bg-gray-700 mb-3" required>

        <label>Email</label>
        <input type="email" name="email" class="w-full p-2 rounded bg-gray-700 mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="w-full p-2 rounded bg-gray-700 mb-4" required>

        <button class="w-full bg-green-600 p-2 rounded font-bold hover:bg-green-700">
            Register
        </button>

        <p class="text-center mt-4">
            Sudah punya akun? <a href="/login" class="text-blue-400">Login</a>
        </p>
    </form>
</div>

</body>
</html>
