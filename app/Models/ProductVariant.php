<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'color_nombre', 'codigo_hex', 'precio_normal', 'precio_descuento', 'stock'];

    public function producto() {
        return $this->belongsTo(Product::class);
    }
    public function imagenes() {
        return $this->hasMany(ProductImage::class, 'product_variant_id');
    }
}


