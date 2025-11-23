<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display transaction report
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'kasir', 'detailTransaksi']);

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->end_date);
        }

        // Filter by kasir
        if ($request->filled('id_kasir')) {
            $query->where('id_kasir', $request->id_kasir);
        }

        $transaksi = $query->latest()->paginate(15);

        // Statistics
        $totalPendapatan = $query->sum('total_harga');
        $totalTransaksi = $query->count();

        return view('laporan.index', compact('transaksi', 'totalPendapatan', 'totalTransaksi'));
    }

    /**
     * Export report to CSV/Excel
     */
    public function export(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'kasir', 'detailTransaksi.barang']);

        // Apply same filters as index
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->end_date);
        }

        if ($request->filled('id_kasir')) {
            $query->where('id_kasir', $request->id_kasir);
        }

        $transaksi = $query->latest()->get();

        // Generate CSV
        $filename = 'laporan_transaksi_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($transaksi) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['No', 'Tanggal', 'Pelanggan', 'Kasir', 'Total Harga', 'Items']);
            
            // Data
            $no = 1;
            foreach ($transaksi as $t) {
                $items = $t->detailTransaksi->map(function($d) {
                    return $d->barang->nama_barang . ' (' . $d->jumlah . 'x)';
                })->implode(', ');
                
                fputcsv($file, [
                    $no++,
                    $t->tanggal_transaksi->format('d/m/Y H:i'),
                    $t->pelanggan->nama_pelanggan,
                    $t->kasir->name,
                    'Rp ' . number_format($t->total_harga, 0, ',', '.'),
                    $items,
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}