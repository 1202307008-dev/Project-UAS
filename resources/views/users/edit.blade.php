<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">

<h1 class="text-3xl font-bold mb-6">Edit User</h1>

<form method="POST" action="/users/{{ $user->id }}" class="w-96">
    @csrf
    @method('PUT')

    <label>Nama</label>
    <input type="text" name="name" value="{{ $user->name }}"
           class="w-full p-2 rounded mb-3 bg-gray-800" required>

    <label>Email (tidak bisa diubah)</label>
    <input type="email" value="{{ $user->email }}"
           class="w-full p-2 rounded mb-3 bg-gray-700 text-gray-400" disabled>

    <button class="bg-yellow-600 px-4 py-2 rounded hover:bg-yellow-700">
        Update
    </button>
</form>

</body>
</html>
