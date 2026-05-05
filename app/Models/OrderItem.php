<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_variant_id', 'cantidad', 'precio_unitario'];

    // Relación: Este detalle pertenece a un pedido grande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relación: Este detalle nos dice qué variante (tono) se vendió
    public function variante()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
