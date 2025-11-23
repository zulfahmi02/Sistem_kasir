@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-people"></i> Data Pelanggan</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pelanggan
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
                        <th>Nama Pelanggan</th>
                        <th>No. Telepon</th>
                        <th>Tanggal Dibuat</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggan as $index => $p)
                    <tr>
                        <td>{{ $pelanggan->firstItem() + $index }}</td>
                        <td><strong>{{ $p->nama_pelanggan }}</strong></td>
                        <td><i class="bi bi-telephone"></i> {{ $p->no_telepon }}</td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('pelanggan.edit', $p->id_pelanggan) }}" class="btn btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">Belum ada data pelanggan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $pelanggan->links() }}
        </div>
    </div>
</div>
@endsection