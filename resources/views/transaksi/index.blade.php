@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-cart"></i> Data Transaksi</h2>
    </div>
    <div class="col-md-6 text-end">
        @if(auth()->user()->role === 'kasir')
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Transaksi Baru
        </a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="80">ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total Harga</th>
                        <th>Items</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                    <tr>
                        <td><strong class="text-primary">#{{ $t->id_transaksi }}</strong></td>
                        <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->pelanggan->nama_pelanggan }}</td>
                        <td>
                            <span class="badge bg-info">{{ $t->kasir->name }}</span>
                        </td>
                        <td><strong class="text-success">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge bg-secondary">{{ $t->detailTransaksi->count() }} item(s)</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.struk', $t->id_transaksi) }}" class="btn btn-sm btn-success" title="Cetak Struk" target="_blank">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">Belum ada transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>
@endsection