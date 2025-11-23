<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'tanggal_transaksi',
        'total_harga',
        'id_pelanggan',
        'id_kasir',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'total_harga' => 'decimal:2',
    ];

    /**
     * Relationship: Transaksi belongs to Pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Relationship: Transaksi belongs to User (Kasir)
     */
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir', 'id');
    }

    /**
     * Relationship: Transaksi has many DetailTransaksi
     */
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Method: buatTransaksi (sesuai class diagram)
     */
    public function buatTransaksi($data)
    {
        return self::create($data);
    }

    /**
     * Method: hitungTotal (sesuai class diagram)
     */
    public function hitungTotal()
    {
        $total = $this->detailTransaksi()->sum('subtotal');
        $this->update(['total_harga' => $total]);
        return $total;
    }
}