<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'bukti_bayar',
        'metode',
        'status',
        'catatan_admin',
        'catatan_penolakan',
        'verified_by',
        'verified_at',
    ];

    protected $appends = ['bukti_bayar_url'];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    public function getBuktiBayarUrlAttribute(): ?string
    {
        return MediaStorage::url($this->bukti_bayar);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
