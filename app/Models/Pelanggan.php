<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'no_telepon',
    ];

    /**
     * Relationship: Pelanggan has many Transaksi
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Method: tambahPelanggan (sesuai class diagram)
     */
    public function tambahPelanggan($data)
    {
        return self::create($data);
    }

    /**
     * Method: updatePelanggan (sesuai class diagram)
     */
    public function updatePelanggan($id, $data)
    {
        $pelanggan = self::find($id);
        if ($pelanggan) {
            $pelanggan->update($data);
            return $pelanggan;
        }
        return null;
    }
}