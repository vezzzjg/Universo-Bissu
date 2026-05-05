<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'session_id'];

    // Relación: Puede pertenecer a un cliente registrado (o a nadie, si es invitado)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: La cesta tiene muchos artículos adentro
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
