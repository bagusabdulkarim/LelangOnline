<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'tb_barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = ['nama_barang', 'tgl', 'harga_awal', 'deskripsi_barang'];

    public function lelang(): HasOne
    {
        return $this->hasOne(Lelang::class, 'id_barang', 'id_barang');
    }

    public function history(): HasMany
    {
        return $this->hasMany(HistoryLelang::class, 'id_barang', 'id_barang');
    }
}