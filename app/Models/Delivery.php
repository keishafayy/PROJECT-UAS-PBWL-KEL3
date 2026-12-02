<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'order_id',
        'staff_id',
        'status',
        'diantar_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'diantar_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
