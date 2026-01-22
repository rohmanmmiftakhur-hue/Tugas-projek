<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $admins = Admin::join('karyawan', 'admins.karyawan_id', '=', 'karyawan.id')
            ->select('admins.*', 'karyawan.nik', 'karyawan.nama')
            ->when($search, function ($query, $search) {
                $query->where('karyawan.nama', 'like', '%' . $search . '%');
            })
            ->orderBy('karyawan.nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admin-index', compact('admins', 'search'));
    }

    public function create()
    {
        return view('admin.admin-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_karyawan' => 'required|exists:karyawan,id',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $karyawan = Karyawan::findOrFail($validated['id_karyawan']);

        Admin::create([
            'karyawan_id' => $validated['id_karyawan'],
            'nik' => $karyawan->nik,
            'nama' => $karyawan->nama,
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan');
    }

    public function edit(Admin $admin)
    {
        return view('admin.admin-edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:8',
        ]);

        $updateData = [
            'email' => $validated['email'],
        ];

        if ($request->password) {
            $updateData['password'] = bcrypt($validated['password']);
        }

        $admin->update($updateData);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil diupdate');
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus');
    }
}
