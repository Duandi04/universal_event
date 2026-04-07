<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = ProgramStudi::with('fakultas')->latest()->paginate(10);
        return view('master.prodi.index', compact('prodis'));
    }

    public function create()
    {
        $fakultas = Fakultas::orderBy('name')->get();
        return view('master.prodi.create', compact('fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fakultas_id' => 'required|exists:fakultas,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:program_studi,code|max:50',
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $prodi)
    {
        $fakultas = Fakultas::orderBy('name')->get();
        return view('master.prodi.edit', compact('prodi', 'fakultas'));
    }

    public function update(Request $request, ProgramStudi $prodi)
    {
        $validated = $request->validate([
            'fakultas_id' => 'required|exists:fakultas,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:program_studi,code,' . $prodi->id,
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')->with('success', 'Data Program Studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $prodi)
    {
        // Add check if prodi is used by profiles
        $prodi->delete();
        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
