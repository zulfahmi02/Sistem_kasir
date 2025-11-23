<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        $data = [
            'totalBarang' => Barang::count(),
            'totalPelanggan' => Pelanggan::count(),
            'totalTransaksi' => Transaksi::count(),
            'totalUser' => User::count(),
        ];

        // Data untuk grafik/chart (5 transaksi terakhir)
        if ($user->role === 'kasir') {
            $data['recentTransaksi'] = Transaksi::with(['pelanggan', 'kasir'])
                ->where('id_kasir', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $data['recentTransaksi'] = Transaksi::with(['pelanggan', 'kasir'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', $data);
    }
}