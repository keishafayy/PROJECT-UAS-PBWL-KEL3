<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $fillable = [
        'nama_usaha',
        'tagline',
        'alamat',
        'no_hp',
        'email',
        'rekening_bank_1',
        'rekening_bank_2',
    ];

    public static function current(): self
    {
        return static::first() ?? new static([
            'nama_usaha' => 'Katering Rasa Nusantara',
            'tagline' => 'Katering Berbasis Jadwal & Masakan Tradisional',
            'alamat' => 'Jl. Raya Nusantara No. 88, Gresik, Jawa Timur',
            'no_hp' => '0812-3456-7890',
            'email' => 'halo@rasanusantara.test',
            'rekening_bank_1' => 'Bank BCA 8830-1928-3011 a.n. Katering Rasa Nusantara',
            'rekening_bank_2' => 'Bank Mandiri 1370-0019-8273 a.n. Katering Rasa Nusantara',
        ]);
    }
}
