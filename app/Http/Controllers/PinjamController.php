<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $pinjams = Pinjam::all();
        } else {
            $pinjams = Pinjam::where('nama_peminjam', auth()->user()->name)->get();
        }
        return view('pinjam.index', compact('pinjams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pinjam.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah_buku' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $data = $request->all();
        $data['status'] = 'diproses'; // Default status for new loans

        Pinjam::create($data);

        return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pinjam $pinjam)
    {
        return view('pinjam.show', compact('pinjam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pinjam $pinjam)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('pinjam.edit', compact('pinjam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pinjam $pinjam)
{
    if (auth()->user()->role === 'admin') {
        // ✅ Admin can only change status
        $request->validate([
            'status' => 'required|in:diproses,dipinjam,dikembalikan',
        ]);

        $oldStatus = $pinjam->status;
        $newStatus = $request->status;

        $pinjam->update([
            'status' => $request->status,
        ]);

        // Handle stock changes based on status
        $buku = $pinjam->buku;
        if ($oldStatus !== 'dipinjam' && $newStatus === 'dipinjam') {
            // Status changed to 'dipinjam', decrease stock
            if ($buku->jumlah_buku >= $pinjam->jumlah_buku) {
                $buku->decrement('jumlah_buku', $pinjam->jumlah_buku);
            } else {
                return back()->withErrors(['status' => 'Stok buku tidak mencukupi untuk mengubah status ke dipinjam.'])->withInput();
            }
        } elseif ($oldStatus === 'dipinjam' && $newStatus === 'dikembalikan') {
            // Status changed to 'dikembalikan', increase stock
            $buku->increment('jumlah_buku', $pinjam->jumlah_buku);
        }
    } else {
        // ✅ Non-admin can edit everything except status
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah_buku' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $oldBukuId = $pinjam->buku_id;
        $oldJumlah = $pinjam->jumlah_buku;
        $newBukuId = $request->buku_id;
        $newJumlah = $request->jumlah_buku;

        // Handle stock changes if book or quantity changed
        if ($oldBukuId !== $newBukuId || $oldJumlah !== $newJumlah) {
            $oldBuku = \App\Models\Buku::find($oldBukuId);
            $newBuku = \App\Models\Buku::find($newBukuId);

            // Check if sufficient stock is available for new book
            if ($newBuku->jumlah_buku < $newJumlah) {
                return back()->withErrors(['jumlah_buku' => 'Stok buku tidak mencukupi.'])->withInput();
            }

            // Restore stock for old book if status is 'dipinjam'
            if ($pinjam->status === 'dipinjam') {
                $oldBuku->increment('jumlah_buku', $oldJumlah);
            }

            // Decrease stock for new book if status is 'dipinjam'
            if ($pinjam->status === 'dipinjam') {
                $newBuku->decrement('jumlah_buku', $newJumlah);
            }
        }

        $pinjam->update([
            'nama_peminjam' => $request->nama_peminjam,
            'buku_id' => $request->buku_id,
            'jumlah_buku' => $request->jumlah_buku,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);
    }

    // ✅ Redirect after successful update
    return redirect()->route('dashboard')->with('success', 'Data peminjaman berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pinjam $pinjam)
    {
        // Restore stock if the book was borrowed
        if ($pinjam->status === 'dipinjam') {
            $pinjam->buku->increment('jumlah_buku', $pinjam->jumlah_buku);
        }

        $pinjam->delete();

        return redirect()->route('pinjam.index')->with('success', 'Peminjaman berhasil dihapus.');
    }
}
