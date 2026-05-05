<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total', 'estatus'];

    // Relación: Un pedido pertenece a un Cliente
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un pedido tiene muchos productos detallados (el ticket)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
