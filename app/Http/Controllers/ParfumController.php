<?php

namespace App\Http\Controllers;

use App\Models\Parfum;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage; // Penting untuk menghapus file gambar

class ParfumController extends Controller
{
    public function index(): View
    {
        $parfums = Parfum::latest()->paginate(5);
        return view('parfum.index', compact('parfums'));
    }

    public function create(): View
    {
        return view('parfum.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar'      => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $gambar = $request->file('gambar');
        $gambar->storeAs('public/parfum', $gambar->hashName());

        Parfum::create([
            'gambar'      => $gambar->hashName(),
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok
        ]);

        return redirect()->route('parfum.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function show(string $id): View
    {
        $parfum = Parfum::findOrFail($id);
        return view('parfum.show', compact('parfum'));
    }

    public function edit(string $id): View
    {
        $parfum = Parfum::findOrFail($id);
        return view('parfum.edit', compact('parfum'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'gambar'      => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $parfum = Parfum::findOrFail($id);

        // Cek jika ada gambar baru yang di-upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambar->storeAs('public/parfum', $gambar->hashName());

            // Hapus gambar lama
            Storage::delete('public/parfum/'.$parfum->gambar);

            // Update data dengan gambar baru
            $parfum->update([
                'gambar'      => $gambar->hashName(),
                'nama'        => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok
            ]);
        } else {
            // Update data tanpa mengubah gambar
            $parfum->update([
                'nama'        => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok
            ]);
        }

        return redirect()->route('parfum.index')->with(['success' => 'Data Berhasil Diupdate!']);
    }

    public function destroy($id): RedirectResponse
    {
        $parfum = Parfum::findOrFail($id);
        Storage::delete('public/parfum/'.$parfum->gambar);
        $parfum->delete();

        return redirect()->route('parfum.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}