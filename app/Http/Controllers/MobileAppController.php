<?php

namespace App\Http\Controllers;

use App\Models\MobileApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MobileAppController extends Controller
{
    public function index()
    {
        // Ngambil semua data dari database terbaru
        $apps = MobileApp::latest()->get();
        return view('mobile_apps.index', compact('apps'));
    }

    public function create()
    {
        return view('mobile_apps.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Data WAJIB
        $request->validate([
            'nama_aplikasi' => 'required|string|max:255',
            'developer'     => 'required|string|max:255',
            'versi'         => 'required|string|max:50',
            'deskripsi'     => 'required|string',
            'gambar'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'gambar.max' => 'Ukuran gambar maksimal 2MB, Bro!',
            'gambar.image' => 'File harus berupa gambar (JPG, PNG, JPEG)'
        ]);

        // 2. Upload Gambar
        $imageName = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images'), $imageName);

        // 3. Simpan ke Database
        MobileApp::create([
            'nama_aplikasi' => $request->nama_aplikasi,
            'developer'     => $request->developer,
            'versi'         => $request->versi,
            'deskripsi'     => $request->deskripsi,
            'gambar'        => $imageName,
        ]);

        return redirect()->route('mobile-apps.index')->with('success', 'Aplikasi berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $app = MobileApp::findOrFail($id);
        
        // Hapus file gambar di folder public/images
        if (File::exists(public_path('images/'.$app->gambar))) {
            File::delete(public_path('images/'.$app->gambar));
        }

        // Hapus data dari database
        $app->delete();
        return redirect()->route('mobile-apps.index')->with('success', 'Aplikasi berhasil dihapus!');
    }
}