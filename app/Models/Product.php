<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use SoftDeletes;
    // Esta línea autoriza qué datos pueden guardarse desde el formulario
    protected $fillable = ['category_id', 'nombre', 'descripcion', 'acerca_de', 'es_estrella', 'Imagen'];

    public function categoria() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function imagenes() {
        return $this->hasMany(ProductImage::class);
    }

    public function variantes() {
        return $this->hasMany(ProductVariant::class);
    }
}