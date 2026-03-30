<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoryLelang extends Model
{
    protected $table = 'history_lelang';
    protected $primaryKey = 'id_history';
    protected $fillable = ['id_lelang', 'id_barang', 'id_user', 'penawaran_harga'];

    public function lelang(): BelongsTo
    {
        return $this->belongsTo(Lelang::class, 'id_lelang', 'id_lelang');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }
}