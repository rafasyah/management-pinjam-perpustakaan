<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jumlah_buku' => 'required|integer|min:0',
            'deskripsi_buku' => 'nullable|string',
        ]);

        $data = $request->all();

        if($request->hasFile('gambar_buku')) {
            $imageName = time().'.'.$request->gambar_buku->extension();
            $request->gambar_buku->move(public_path('images'), $imageName);
            $data['gambar_buku'] = 'images/'.$imageName;
        }

        Buku::create($data);

        return redirect()->route('bukus.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jumlah_buku' => 'required|integer|min:0',
            'deskripsi_buku' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar_buku')) {
            // Delete old image if exists
            if ($buku->gambar_buku && file_exists(public_path($buku->gambar_buku))) {
                unlink(public_path($buku->gambar_buku));
            }

            $imageName = time() . '.' . $request->gambar_buku->extension();
            $request->gambar_buku->move(public_path('images'), $imageName);
            $data['gambar_buku'] = 'images/' . $imageName;
        }

        $buku->update($data);

        return redirect()->route('bukus.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        // Delete associated image if exists
        if ($buku->gambar_buku && file_exists(public_path($buku->gambar_buku))) {
            unlink(public_path($buku->gambar_buku));
        }

        $buku->delete();

        return redirect()->route('bukus.index')->with('success', 'Buku berhasil dihapus.');
    }
}
