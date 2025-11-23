@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-3 gap-6">

    <!-- Card Total User -->
    <div class="bg-gray-800 p-6 rounded-lg shadow border border-gray-700">
        <h2 class="text-lg font-semibold">Total Users</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalUsers }}</p>
    </div>

    <!-- Card Total Absensi -->
    <div class="bg-gray-800 p-6 rounded-lg shadow border border-gray-700">
        <h2 class="text-lg font-semibold">Total Absensi Hari Ini</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalAbsensi }}</p>
    </div>

    <!-- Card Info Sistem -->
    <div class="bg-gray-800 p-6 rounded-lg shadow border border-gray-700">
        <h2 class="text-lg font-semibold">Informasi Sistem</h2>
        <p class="text-gray-400 mt-2">Dashboard modern DaftarHadir dengan CRUD.</p>
    </div>

</div>

@endsection
