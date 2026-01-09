<?php

namespace App\Http\Controllers;

use App\Models\lat10_Keahlian_23312171;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class lat10_Keahlian_Controller_23312171 extends Controller
{
    // Tampil semua keahlian
    public function index()
    {
        $keahlians = lat10_Keahlian_23312171::visible()->ordered()->get();
        return view('lat10_keahlian.lat10_index_keahlian_23312171', compact('keahlians'));
    }

    // API - Tampil semua keahlian (JSON)
    public function apiIndex()
    {
        $keahlians = lat10_Keahlian_23312171::visible()->ordered()->get();
        return response()->json([
            'success' => true,
            'data' => $keahlians
        ]);
    }

    // Form tambah keahlian
    public function create()
    {
        return view('lat10_keahlian.lat10_create_keahlian_23312171');
    }

    // Simpan keahlian baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_keahlian' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'icon' => 'required|string|max:50',
        ]);

        lat10_Keahlian_23312171::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data keahlian berhasil ditambahkan!'
        ]);
    }

    // Tampil detail keahlian
    public function show($id)
    {
        $keahlian = lat10_Keahlian_23312171::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $keahlian
        ]);
    }

    // Form edit keahlian
    public function edit($id)
    {
        $keahlian = lat10_Keahlian_23312171::findOrFail($id);
        return view('lat10_keahlian.lat10_edit_keahlian_23312171', compact('keahlian'));
    }

    // Update keahlian
    public function update(Request $request, $id)
    {
        $keahlian = lat10_Keahlian_23312171::findOrFail($id);

        $validated = $request->validate([
            'nama_keahlian' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'icon' => 'required|string|max:50',
        ]);

        $keahlian->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data keahlian berhasil diupdate!'
        ]);
    }

    // Hapus keahlian
    public function destroy($id)
    {
        $keahlian = lat10_Keahlian_23312171::findOrFail($id);
        $keahlian->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data keahlian berhasil dihapus!'
        ]);
    }

    // Toggle visibility
    public function toggleVisibility($id)
    {
        $keahlian = lat10_Keahlian_23312171::findOrFail($id);
        $keahlian->update(['visible' => !$keahlian->visible]);

        return response()->json([
            'success' => true,
            'message' => 'Status visibility berhasil diubah!'
        ]);
    }

    // API - Pencarian keahlian
    public function search(Request $request)
    {
        $keyword = $request->get('keyword', '');
        $keahlians = lat10_Keahlian_23312171::visible()->search($keyword)->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $keahlians
        ]);
    }
}