@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
    }
    
    .welcome-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1rem;
        opacity: 0.95;
    }
    
    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid var(--gray-200);
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: var(--gray-900);
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        font-weight: 500;
    }
    
    /* Quick Actions */
    .quick-actions {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid var(--gray-200);
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 1rem;
    }
    
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid var(--gray-200);
        background: white;
        color: var(--gray-700);
    }
    
    .action-btn:hover {
        background: var(--gray-50);
        border-color: var(--gray-300);
        transform: translateY(-2px);
        color: var(--gray-900);
    }
    
    .action-btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-color: transparent;
    }
    
    .action-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        color: white;
    }
    
    /* Transaction Table */
    .transactions-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    
    .card-header {
        background: var(--gray-50);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--gray-200);
    }
    
    .simple-table {
        width: 100%;
        margin-bottom: 0;
    }
    
    .simple-table thead th {
        background: var(--gray-50);
        color: var(--gray-700);
        font-size: 0.85rem;
        font-weight: 600;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid var(--gray-200);
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .simple-table tbody tr {
        border-bottom: 1px solid var(--gray-200);
        transition: background 0.2s;
    }
    
    .simple-table tbody tr:hover {
        background: var(--gray-50);
    }
    
    .simple-table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        color: var(--gray-800);
        font-size: 0.875rem;
    }
    
    .badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.75rem;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-info {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-purple {
        background: #e9d5ff;
        color: #6b21a8;
    }
    
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }
    
    .empty-icon {
        font-size: 3rem;
        color: var(--gray-300);
        margin-bottom: 1rem;
    }
    
    .empty-title {
        color: var(--gray-600);
        font-size: 1.125rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .empty-text {
        color: var(--gray-500);
        font-size: 0.875rem;
    }
    
    .footer-info {
        text-align: center;
        margin-top: 2rem;
        padding: 1rem;
        color: var(--gray-600);
        font-size: 0.875rem;
    }
    
    .status-online {
        color: var(--success-color);
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<!-- Welcome Section -->
<div class="welcome-section">
    <div class="row align-items-center">
        <div class="col-md-9">
            <h1 class="welcome-title">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>
            <p class="welcome-subtitle mb-0">
                @if(auth()->user()->role === 'admin')
                    <i class="bi bi-shield-check"></i> Administrator - Akses Penuh Sistem
                @else
                    <i class="bi bi-cart3"></i> Kasir - Manajemen Transaksi
                @endif
            </p>
        </div>
        <div class="col-md-3 text-end d-none d-md-block">
            <i class="bi bi-{{ auth()->user()->role === 'admin' ? 'shield-check' : 'cart3' }}" style="font-size: 4rem; opacity: 0.3;"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #e0e7ff; color: var(--primary-color);">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-value">{{ $totalBarang }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #fce7f3; color: #ec4899;">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-value">{{ $totalPelanggan }}</div>
            <div class="stat-label">Total Pelanggan</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-value">{{ $totalTransaksi }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);">
                <i class="bi bi-person-badge"></i>
            </div>
            <div class="stat-value">{{ $totalUser }}</div>
            <div class="stat-label">Pengguna Sistem</div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h5 class="section-title">
        <i class="bi bi-lightning-charge-fill"></i> Akses Cepat
    </h5>
    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->role === 'kasir')
        <a href="{{ route('transaksi.create') }}" class="action-btn action-btn-primary">
            <i class="bi bi-plus-circle"></i> Transaksi Baru
        </a>
        <a href="{{ route('transaksi.index') }}" class="action-btn">
            <i class="bi bi-clock-history"></i> Riwayat
        </a>
        @endif
        
        <a href="{{ route('barang.index') }}" class="action-btn">
            <i class="bi bi-box-seam"></i> Produk
        </a>
        
        <a href="{{ route('pelanggan.index') }}" class="action-btn">
            <i class="bi bi-people"></i> Pelanggan
        </a>
        
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="action-btn">
            <i class="bi bi-shield-check"></i> Pengguna
        </a>
        <a href="{{ route('laporan.index') }}" class="action-btn">
            <i class="bi bi-graph-up"></i> Laporan
        </a>
        @endif
    </div>
</div>

<!-- Recent Transactions -->
<div class="transactions-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="section-title mb-0">
                <i class="bi bi-clock-history"></i> Transaksi Terbaru
            </h5>
            @if(auth()->user()->role === 'kasir')
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
            @else
            <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">
                Laporan Lengkap <i class="bi bi-arrow-right"></i>
            </a>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        @if($recentTransaksi->count() > 0)
        <div class="table-responsive">
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal & Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Item</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTransaksi as $t)
                    <tr>
                        <td>
                            <strong style="color: var(--primary-color);">
                                #{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}
                            </strong>
                        </td>
                        <td>
                            <div>{{ $t->tanggal_transaksi->format('d/m/Y') }}</div>
                            <small style="color: var(--gray-500);">{{ $t->tanggal_transaksi->format('H:i') }}</small>
                        </td>
                        <td>{{ $t->pelanggan->nama_pelanggan }}</td>
                        <td>
                            <span class="badge badge-purple">
                                {{ $t->kasir->name }}
                            </span>
                        </td>
                        <td>
                            <strong style="color: var(--gray-900);">
                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            <span class="badge badge-info">
                                {{ $t->detailTransaksi->count() }} item
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-success">
                                <i class="bi bi-check-circle-fill"></i> Selesai
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
            <h5 class="empty-title">Belum Ada Transaksi</h5>
            <p class="empty-text">Transaksi akan muncul di sini</p>
            @if(auth()->user()->role === 'kasir')
            <a href="{{ route('transaksi.create') }}" class="action-btn action-btn-primary mt-3">
                <i class="bi bi-plus-circle"></i> Buat Transaksi Pertama
            </a>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Footer Info -->
<div class="footer-info">
    <i class="bi bi-server"></i> Status Sistem: <span class="status-online">Online</span> | 
    <i class="bi bi-clock"></i> {{ now()->format('d M Y, H:i:s') }}
</div>
@endsection