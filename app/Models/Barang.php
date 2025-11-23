<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    /**
     * Relationship: Barang has many DetailTransaksi
     */
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_barang', 'id_barang');
    }

    /**
     * Method: tambahBarang (sesuai class diagram)
     */
    public function tambahBarang($data)
    {
        return self::create($data);
    }

    /**
     * Method: updateBarang (sesuai class diagram)
     */
    public function updateBarang($id, $data)
    {
        $barang = self::find($id);
        if ($barang) {
            $barang->update($data);
            return $barang;
        }
        return null;
    }

    /**
     * Method: hapusBarang (sesuai class diagram)
     */
    public function hapusBarang($id)
    {
        $barang = self::find($id);
        if ($barang) {
            $barang->delete();
            return true;
        }
        return false;
    }

    /**
     * Method: cekStok (sesuai class diagram)
     */
    public function cekStok()
    {
        return $this->stok;
    }
}