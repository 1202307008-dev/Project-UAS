@extends('layouts.main')

@section('title', 'Data Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Data Absensi</h3>
    <a href="/absensi/create" class="btn btn-primary">Tambah Absensi</a>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>
                        <a href="/absensi/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="/absensi/{{ $item->id }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
