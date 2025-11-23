<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        $data = Absensi::with('user')->latest()->get();
        return view('absensi.index', compact('data'));
    }

    public function create()
    {
        $users = User::all();
        return view('absensi.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required',
        ]);

        Absensi::create($request->all());

        return redirect('/absensi')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $absen = Absensi::findOrFail($id);
        $users = User::all();
        return view('absensi.edit', compact('absen', 'users'));
    }

    public function update(Request $request, $id)
    {
        $absen = Absensi::findOrFail($id);
        $absen->update($request->all());

        return redirect('/absensi')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        Absensi::destroy($id);
        return redirect('/absensi')->with('success', 'Data berhasil dihapus');
    }
}
