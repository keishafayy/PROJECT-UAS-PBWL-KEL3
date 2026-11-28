<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['nama', 'satuan'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_ingredients')
                    ->withPivot('takaran')
                    ->withTimestamps();
    }
}
