@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-box"></i> Data Barang</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $index => $b)
                    <tr>
                        <td>{{ $barang->firstItem() + $index }}</td>
                        <td><strong>{{ $b->nama_barang }}</strong></td>
                        <td><span class="text-success fw-bold">Rp {{ number_format($b->harga, 0, ',', '.') }}</span></td>
                        <td>
                            @if($b->stok > 10)
                            <span class="badge bg-success">{{ $b->stok }}</span>
                            @elseif($b->stok > 0)
                            <span class="badge bg-warning">{{ $b->stok }}</span>
                            @else
                            <span class="badge bg-danger">{{ $b->stok }}</span>
                            @endif
                        </td>
                        <td>
                            @if($b->stok > 0)
                            <span class="badge bg-success">Tersedia</span>
                            @else
                            <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('barang.edit', $b->id_barang) }}" class="btn btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">Belum ada data barang</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $barang->links() }}
        </div>
    </div>
</div>
@endsection