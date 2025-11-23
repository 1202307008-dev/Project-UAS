@extends('layouts.main')
@section('title', 'Kelola Users')

@section('content')

<div class="flex justify-between mb-6">
    <input type="text" placeholder="Cari user..."
        class="px-4 py-2 rounded bg-gray-800 border border-gray-700 text-white w-64"
        id="tableSearch">

    <a href="/users/create" 
       class="bg-cyan-600 hover:bg-cyan-700 px-4 py-2 rounded text-white shadow">
       + Tambah User
    </a>
</div>

<div class="relative overflow-x-auto shadow rounded-lg border border-gray-700">
    <table class="w-full text-left">
        <thead class="bg-gray-800 border-b border-gray-700">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Email</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody id="tableBody">
            @foreach($users as $u)
            <tr class="border-b border-gray-700 hover:bg-gray-800">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $u->name }}</td>
                <td class="p-3">{{ $u->email }}</td>
                <td class="p-3 flex gap-3">

                    <a href="/users/{{ $u->id }}/edit"
                        class="text-yellow-400 hover:text-yellow-500">
                        Edit
                    </a>

                    <form action="/users/{{ $u->id }}" method="POST">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Yakin hapus user ini?')"
                                class="text-red-400 hover:text-red-500">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.getElementById('tableSearch').addEventListener('keyup', function(){
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? '' : 'none';
    });
});
</script>

@endsection
