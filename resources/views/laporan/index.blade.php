@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="row mb-3">
    <div class="col">
        <h2><i class="bi bi-file-earmark-text"></i> Laporan Transaksi</h2>
    </div>
</div>

<!-- Filter Card -->
<div class="card mb-3">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter Laporan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kasir</label>
                <select class="form-select" name="id_kasir">
                    <option value="">-- Semua Kasir --</option>
                    @php
                        $kasirs = \App\Models\User::where('role', 'kasir')->get();
                    @endphp
                    @foreach($kasirs as $kasir)
                    <option value="{{ $kasir->id }}" {{ request('id_kasir') == $kasir->id ? 'selected' : '' }}>
                        {{ $kasir->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Pendapatan</h6>
                        <h3 class="mb-0 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Transaksi</h6>
                        <h3 class="mb-0 text-info">{{ $totalTransaksi }}</h3>
                    </div>
                    <div class="text-info" style="font-size: 2.5rem;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Button -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('laporan.export') }}" method="GET" class="d-inline">
            <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            <input type="hidden" name="id_kasir" value="{{ request('id_kasir') }}">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export ke CSV
            </button>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                    <tr>
                        <td><strong class="text-primary">#{{ $t->id_transaksi }}</strong></td>
                        <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->pelanggan->nama_pelanggan }}</td>
                        <td><span class="badge bg-info">{{ $t->kasir->name }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-secondary" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#detail{{ $t->id_transaksi }}">
                                {{ $t->detailTransaksi->count() }} item(s) <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="collapse mt-2" id="detail{{ $t->id_transaksi }}">
                                <ul class="list-group list-group-sm">
                                    @foreach($t->detailTransaksi as $detail)
                                    <li class="list-group-item py-1">
                                        {{ $detail->barang->nama_barang }} ({{ $detail->jumlah }}x) - 
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <td><strong class="text-success">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('transaksi.struk', $t->id_transaksi) }}" 
                                   class="btn btn-success" target="_blank" title="Cetak Struk">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" 
                                      method="POST" class="d-inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus Transaksi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">Tidak ada transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $transaksi->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection