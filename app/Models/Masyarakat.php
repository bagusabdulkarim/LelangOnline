<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Masyarakat extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'tb_masyarakat';
    protected $primaryKey = 'id_user';
    protected $fillable = ['nama_lengkap', 'username', 'password', 'telp'];
    protected $hidden = ['password'];

    public function historyLelang(): HasMany
    {
        return $this->hasMany(HistoryLelang::class, 'id_user', 'id_user');
    }

    public function lelangMenang(): HasMany
    {
        return $this->hasMany(Lelang::class, 'id_user', 'id_user');
    }
}