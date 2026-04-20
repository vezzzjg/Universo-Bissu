<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nombre', 'parent_id'];

    // Una categoría puede tener subcategorías
    public function subcategorias() {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
