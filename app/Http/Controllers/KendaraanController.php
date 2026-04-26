<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with('user')->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        $users = User::all();
        return view('kendaraan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nopol' => 'required|unique:kendaraans',
            'jenis_kendaraan' => 'required',
            'user_id' => 'required'
        ]);

        Kendaraan::create($request->all());
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function show($id)
    {
        $kendaraan = Kendaraan::with('user')->findOrFail($id);
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $users = User::all();
        return view('kendaraan.edit', compact('kendaraan', 'users'));
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->update($request->all());
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        Kendaraan::findOrFail($id)->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}