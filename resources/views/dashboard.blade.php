@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* Clean Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
    }
    
    .welcome-title {
        font-size: 1.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    /* Simple Stat Cards */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #e0e0e0;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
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
        color: #2d3748;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #718096;
        font-weight: 500;
    }
    
    /* Quick Actions */
    .quick-actions {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e0e0e0;
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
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
        border: 1px solid #e0e0e0;
        background: white;
        color: #4a5568;
    }
    
    .action-btn:hover {
        background: #f7fafc;
        border-color: #cbd5e0;
        transform: translateY(-2px);
        color: #2d3748;
    }
    
    .action-btn-primary {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .action-btn-primary:hover {
        background: #5568d3;
        border-color: #5568d3;
        color: white;
    }
    
    /* Transaction Table */
    .transactions-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }
    
    .card-header {
        background: #f7fafc;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .simple-table {
        width: 100%;
        margin-bottom: 0;
    }
    
    .simple-table thead th {
        background: #f7fafc;
        color: #4a5568;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #e0e0e0;
        text-align: left;
    }
    
    .simple-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }
    
    .simple-table tbody tr:hover {
        background: #f9fafb;
    }
    
    .simple-table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        color: #2d3748;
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
        background: #d4edda;
        color: #155724;
    }
    
    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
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
        color: #cbd5e0;
        margin-bottom: 1rem;
    }
    
    .empty-title {
        color: #718096;
        font-size: 1.125rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .empty-text {
        color: #a0aec0;
        font-size: 0.875rem;
    }
    
    /* Footer Info */
    .footer-info {
        text-align: center;
        margin-top: 2rem;
        padding: 1rem;
        color: #718096;
        font-size: 0.875rem;
    }
    
    .status-online {
        color: #48bb78;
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
            <div class="stat-icon" style="background: #e0e7ff; color: #667eea;">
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
            <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-value">{{ $totalTransaksi }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5; color: #10b981;">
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
                            <strong style="color: #667eea;">
                                #{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}
                            </strong>
                        </td>
                        <td>
                            <div>{{ $t->tanggal_transaksi->format('d/m/Y') }}</div>
                            <small style="color: #718096;">{{ $t->tanggal_transaksi->format('H:i') }}</small>
                        </td>
                        <td>{{ $t->pelanggan->nama_pelanggan }}</td>
                        <td>
                            <span class="badge badge-purple">
                                {{ $t->kasir->name }}
                            </span>
                        </td>
                        <td>
                            <strong style="color: #2d3748;">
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