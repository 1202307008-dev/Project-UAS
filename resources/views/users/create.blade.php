<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">

<h1 class="text-3xl font-bold mb-6">Tambah User</h1>

<form method="POST" action="/users" class="w-96">
    @csrf

    <label>Nama</label>
    <input type="text" name="name"
           class="w-full p-2 rounded mb-3 bg-gray-800" required>

    <label>Email</label>
    <input type="email" name="email"
           class="w-full p-2 rounded mb-3 bg-gray-800" required>

    <label>Password</label>
    <input type="password" name="password"
           class="w-full p-2 rounded mb-4 bg-gray-800" required>

    <button class="bg-green-600 px-4 py-2 rounded hover:bg-green-700">
        Simpan
    </button>
</form>

</body>
</html>
