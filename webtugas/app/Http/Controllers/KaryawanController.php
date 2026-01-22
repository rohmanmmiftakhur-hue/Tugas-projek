<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    //
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $query = Karyawan::query();
        if ($keyword) {
            $query->where('nama', 'LIKE', "%{$keyword}%");
        }

        $warga = $query->paginate(10)->onEachSide(1);
        return view('karyawan.karyawan-index', [
            'karyawan' => $warga,
            'search' => $keyword
        ]);
    }

    public function create()
    {
        return view('karyawan.karyawan-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:karyawan,nik',
            'nama' => 'required|string|max:255',
            'jk' => 'required|in:laki-laki,perempuan',
            'asal' => 'string|max:255',
            'tgl_lahir' => 'date',
            'alamat' => 'nullable|string',
        ]);

        // simpan ke database (sesuaikan nama model/table)
        Karyawan::create($validated);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.karyawan-edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:karyawan,nik,' . $karyawan->id,
            'nama' => 'required|string|max:255',
            'jk' => 'required|in:laki-laki,perempuan',
            'asal' => 'string|max:255',
            'tgl_lahir' => 'date',
            'alamat' => 'nullable|string',
        ]);

        $karyawan->update($validated);
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diupdate.');
    }

    public function delete(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return response()->json([]);
        }

        $karyawan = Karyawan::where('nama', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get(['id', 'nama', 'nik']);

        return response()->json($karyawan);
    }
}
