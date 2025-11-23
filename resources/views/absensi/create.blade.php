@extends('layouts.main')

@section('title', 'Tambah Absensi')

@section('content')
<h3 class="mb-4">Tambah Data Absensi</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="/absensi" method="POST">
            @csrf

            <div class="mb-3">
                <label>User</label>
                <select name="user_id" class="form-select">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option>Hadir</option>
                    <option>Izin</option>
                    <option>Sakit</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea class="form-control" name="keterangan"></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
        </form>

    </div>
</div>
@endsection
