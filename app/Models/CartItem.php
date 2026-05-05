<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'product_variant_id', 'cantidad'];

    // Relación: Este artículo pertenece a una cesta específica
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // Relación: Este artículo es un tono exacto de tu inventario
    public function variante()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
