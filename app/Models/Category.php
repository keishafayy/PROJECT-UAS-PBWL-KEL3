<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'foto',
        'is_active',
    ];

    protected $appends = ['foto_url'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug) && ! empty($category->nama)) {
                $category->slug = Str::slug($category->nama);
            }
        });
    }

    public function getFotoUrlAttribute(): ?string
    {
        return MediaStorage::url($this->foto);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
