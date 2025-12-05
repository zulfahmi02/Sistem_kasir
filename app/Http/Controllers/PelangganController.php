<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Pelanggan::latest()->paginate(10);
        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'no_telepon' => 'required|max:15',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'no_telepon' => 'required|max:15',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);
            
            // Cek apakah pelanggan sudah pernah melakukan transaksi
            if ($pelanggan->transaksi()->exists()) {
                return redirect()->route('pelanggan.index')
                    ->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi!');
            }
            
            $pelanggan->delete();

            return redirect()->route('pelanggan.index')
                ->with('success', 'Data pelanggan berhasil dihapus!');
                
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle foreign key constraint error
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi!');
        } catch (\Exception $e) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Terjadi kesalahan saat menghapus pelanggan!');
        }
    }
}