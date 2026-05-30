<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kasir extends Model
{
    /** @use HasFactory<\Database\Factories\KasirFactory> */
    use HasFactory;

    protected $table = 'kasir';

    protected $primaryKey = 'id_kasir';

    protected $fillable = [
        'nama_kasir',
        'id_cabang',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_kasir', 'id_kasir');
    }
}
