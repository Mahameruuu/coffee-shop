<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    /** @use HasFactory<\Database\Factories\TransaksiFactory> */
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'no_bon',
        'tanggal_waktu',
        'id_kasir',
        'id_member',
        'voucher',
        'ppn',
        'total_bayar',
        'uang_tunai',
        'kembalian',
        'poin_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_waktu' => 'datetime',
            'voucher' => 'decimal:2',
            'ppn' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'uang_tunai' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id_kasir');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'id_member', 'id_member');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
