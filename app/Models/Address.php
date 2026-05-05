<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'calle_y_numero', 'colonia', 'codigo_postal', 'ciudad', 'estado', 'referencias'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
