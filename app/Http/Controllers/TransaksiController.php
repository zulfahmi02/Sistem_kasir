<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user && $user->role === 'kasir') {
            $transaksi = Transaksi::with(['pelanggan', 'kasir'])
                ->where('id_kasir', $user->id)
                ->latest()
                ->paginate(10);
        } else {
            $transaksi = Transaksi::with(['pelanggan', 'kasir'])
                ->latest()
                ->paginate(10);
        }
        
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::where('stok', '>', 0)->get();
        $pelanggan = Pelanggan::all();
        
        return view('transaksi.create', compact('barang', 'pelanggan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:barang,id_barang',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        
        try {
            // Buat transaksi
            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'total_harga' => 0,
                'id_pelanggan' => $request->id_pelanggan,
                'id_kasir' => Auth::id(),
            ]);

            $totalHarga = 0;

            // Proses setiap item
            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['id_barang']);
                
                // Cek stok
                if ($barang->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi!");
                }

                // Hitung subtotal
                $subtotal = $barang->harga * $item['jumlah'];
                
                // Buat detail transaksi
                $detail = DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_barang' => $barang->id_barang,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ]);

                // Update stok barang
                $detail->updateStokBarang();
                
                $totalHarga += $subtotal;
            }

            // Update total harga transaksi
            $transaksi->update(['total_harga' => $totalHarga]);

            DB::commit();

            return redirect()->route('transaksi.struk', $transaksi->id_transaksi)
                ->with('success', 'Transaksi berhasil dibuat!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    /**
     * Display transaction receipt/struk
     */
    public function struk($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'detailTransaksi.barang'])
            ->findOrFail($id);
            
        return view('transaksi.struk', compact('transaksi'));
    }

    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        
        try {
            $transaksi = Transaksi::with('detailTransaksi.barang')->findOrFail($id);
            
            // Kembalikan stok barang untuk setiap detail transaksi
            foreach ($transaksi->detailTransaksi as $detail) {
                if ($detail->barang) {
                    $detail->barang->stok += $detail->jumlah;
                    $detail->barang->save();
                }
            }
            
            // Hapus detail transaksi
            $transaksi->detailTransaksi()->delete();
            
            // Hapus transaksi
            $transaksi->delete();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Transaksi berhasil dihapus dan stok barang telah dikembalikan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}