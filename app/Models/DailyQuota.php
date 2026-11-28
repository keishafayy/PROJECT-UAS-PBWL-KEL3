<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyQuota extends Model
{
    protected $fillable = ['tanggal', 'kuota', 'terpakai'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terpakai);
    }
}