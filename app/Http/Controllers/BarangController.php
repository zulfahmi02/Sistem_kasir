<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::latest()->paginate(10);
        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            // Cek apakah barang sudah pernah digunakan dalam transaksi
            if ($barang->detailTransaksi()->exists()) {
                return redirect()->route('barang.index')
                    ->with('error', 'Barang tidak dapat dihapus karena sudah ada dalam transaksi!');
            }
            
            $barang->delete();

            return redirect()->route('barang.index')
                ->with('success', 'Data barang berhasil dihapus!');
                
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle foreign key constraint error
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah ada dalam transaksi!');
        } catch (\Exception $e) {
            return redirect()->route('barang.index')
                ->with('error', 'Terjadi kesalahan saat menghapus barang!');
        }
    }
}