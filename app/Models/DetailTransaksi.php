<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_transaksi',
        'id_barang',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relationship: DetailTransaksi belongs to Transaksi
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Relationship: DetailTransaksi belongs to Barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Method: hitungSubtotal (sesuai class diagram)
     */
    public function hitungSubtotal(): float
    {
        $barang = $this->barang;
        if ($barang && $this->jumlah) {
            $harga = is_numeric($barang->harga) ? (float)$barang->harga : 0.0;
            $jumlah = is_numeric($this->jumlah) ? (float)$this->jumlah : 0.0;
            $this->subtotal = $harga * $jumlah;
            $this->save();
            return (float)$this->subtotal;
        }
        return 0.0;
    }

    /**
     * Method: updateStokBarang (sesuai class diagram)
     */
    public function updateStokBarang()
    {
        $barang = $this->barang;
        if ($barang) {
            $barang->stok -= $this->jumlah;
            $barang->save();
            return true;
        }
        return false;
    }
}