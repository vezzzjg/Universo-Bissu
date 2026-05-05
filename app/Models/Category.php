<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = ['nombre', 'parent_id'];
    
    // Una categoría puede tener subcategorías
    public function subcategorias() {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
