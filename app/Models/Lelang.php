<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lelang extends Model
{
    protected $table = 'tb_lelang';
    protected $primaryKey = 'id_lelang';
    protected $fillable = ['id_barang', 'tgl_lelang', 'harga_akhir', 'id_user', 'id_petugas', 'status'];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function pemenang(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function history(): HasMany
    {
        return $this->hasMany(HistoryLelang::class, 'id_lelang', 'id_lelang');
    }
}