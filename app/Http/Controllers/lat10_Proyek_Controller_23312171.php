<?php

namespace App\Http\Controllers;

use App\Models\lat10_Proyek_23312171;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;

class lat10_Proyek_Controller_23312171 extends Controller
{
    // Tampil semua proyek
    public function index()
    {
        $proyeks = lat10_Proyek_23312171::visible()->ordered()->get();
        return view('lat10_proyek.lat10_index_proyek_23312171', compact('proyeks'));
    }
    
    // API - Tampil semua proyek (JSON)
    public function apiIndex()
    {
        $proyeks = lat10_Proyek_23312171::visible()->ordered()->get();
        return response()->json([
            'success' => true,
            'data' => $proyeks
        ]);
    }
    
    // Form tambah proyek
    public function create()
    {
        return view('lat10_proyek.lat10_create_proyek_23312171');
    }

    // Simpan proyek baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:150',
            'tahun_proyek' => 'required|integer|min:2000|max:2100',
            'jenis_proyek' => 'required|string|max:100',
            'tim' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'durasi' => 'nullable|string|max:50',
            'video' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('lat10_proyek_23312171', 'public');
        }

        lat10_Proyek_23312171::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data proyek berhasil ditambahkan!'
        ]);
    }

    // Tampil detail proyek
    public function show($id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);
        
        // Deteksi referrer untuk menentukan tombol back
        $referrer = request()->headers->get('referer');
        $backUrl = route('lat10-proyek.index'); // default ke index
        
        // Jika dari halaman admin (index), kembali ke admin
        if ($referrer && strpos($referrer, 'lat10-proyek') !== false) {
            $backUrl = route('lat10-proyek.index');
        }
        // Jika dari halaman biodata, kembali ke biodata
        elseif ($referrer && strpos($referrer, '/') !== false) {
            // Cek apakah referrer adalah halaman root/biodata
            if (strpos($referrer, route('lat10.biodata')) !== false || strpos($referrer, '/#') !== false) {
                $backUrl = route('lat10.biodata') . '#riwayat-proyek';
            }
        }
        
        return view('lat10_proyek.lat10_show_proyek_23312171', compact('proyek', 'backUrl'));
    }

    // API - Tampil detail proyek
    public function apiShow($id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $proyek
        ]);
    }

    // Form edit proyek
    public function edit($id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);
        
        // Deteksi referrer untuk menentukan back url
        $referrer = request()->headers->get('referer');
        $backUrl = route('lat10-proyek.show', $proyek->id); // default ke show
        
        // Jika dari halaman admin (index), kembali ke admin
        if ($referrer && strpos($referrer, 'lat10-proyek') !== false) {
            $backUrl = route('lat10-proyek.index');
        }
        // Jika dari halaman detail, kembali ke detail
        elseif ($referrer && strpos($referrer, 'lat10-proyek/' . $proyek->id) !== false) {
            $backUrl = route('lat10-proyek.show', $proyek->id);
        }
        
        return view('lat10_proyek.lat10_edit_proyek_23312171', compact('proyek', 'backUrl'));
    }

    // Update proyek
    public function update(Request $request, $id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);

        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:150',
            'tahun_proyek' => 'required|integer|min:2000|max:2100',
            'jenis_proyek' => 'required|string|max:100',
            'tim' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'durasi' => 'nullable|string|max:50',
            'video' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle upload gambar baru
        if ($request->hasFile('gambar')) {
            if ($proyek->gambar) {
                Storage::disk('public')->delete($proyek->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('lat10_proyek_23312171', 'public');
        }

        $proyek->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data proyek berhasil diupdate!'
        ]);
    }

    // Hapus proyek
    public function destroy($id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);
        
        // Hapus gambar jika ada
        if ($proyek->gambar) {
            Storage::disk('public')->delete($proyek->gambar);
        }
        
        $proyek->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data proyek berhasil dihapus!'
        ]);
    }

    // Toggle visibility
    public function toggleVisibility($id)
    {
        $proyek = lat10_Proyek_23312171::findOrFail($id);
        $proyek->update(['visible' => !$proyek->visible]);

        return response()->json([
            'success' => true,
            'message' => 'Status visibility berhasil diubah!'
        ]);
    }

    // API - Pencarian proyek
    public function search(Request $request)
    {
        $keyword = $request->get('keyword', '');
        $proyeks = lat10_Proyek_23312171::visible()->search($keyword)->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $proyeks
        ]);
    }
}