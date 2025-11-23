<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ $transaksi->id_transaksi }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
        .struk-container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 2px dashed #333;
            font-family: 'Courier New', monospace;
        }
        .struk-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .struk-item {
            margin-bottom: 8px;
        }
        .struk-footer {
            border-top: 2px dashed #333;
            padding-top: 10px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="no-print text-center my-3">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak Struk
        </button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="struk-container">
        <!-- Header -->
        <div class="struk-header">
            <h4 class="mb-0"><strong>SISTEM KASIR</strong></h4>
            <small>Jl. Contoh No. 123, Kota</small><br>
            <small>Telp: 0812-3456-7890</small>
        </div>

        <!-- Info Transaksi -->
        <div class="mb-3">
            <table class="table table-borderless table-sm mb-0" style="font-size: 13px;">
                <tr>
                    <td width="100">No. Transaksi</td>
                    <td>: <strong>#{{ $transaksi->id_transaksi }}</strong></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: {{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Kasir</td>
                    <td>: {{ $transaksi->kasir->name }}</td>
                </tr>
                <tr>
                    <td>Pelanggan</td>
                    <td>: {{ $transaksi->pelanggan->nama_pelanggan }}</td>
                </tr>
            </table>
        </div>

        <hr style="border-top: 1px dashed #333;">

        <!-- Items -->
        <div class="mb-3">
            @foreach($transaksi->detailTransaksi as $detail)
            <div class="struk-item">
                <div class="d-flex justify-content-between">
                    <div style="flex: 1;">
                        <strong>{{ $detail->barang->nama_barang }}</strong><br>
                        <small>{{ $detail->jumlah }} x Rp {{ number_format($detail->barang->harga, 0, ',', '.') }}</small>
                    </div>
                    <div class="text-end">
                        <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Total -->
        <div class="struk-footer">
            <div class="d-flex justify-content-between mb-2">
                <strong>TOTAL:</strong>
                <h5 class="mb-0"><strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong></h5>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4" style="font-size: 12px;">
            <p class="mb-1">Terima kasih atas kunjungan Anda!</p>
            <p class="mb-0">Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>