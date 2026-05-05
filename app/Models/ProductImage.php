<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    // Damos permiso para guardar estos tres datos desde el controlador
    protected $fillable = ['product_variant_id', 'product_id', 'ruta', 'es_portada'];

    // La relación inversa (para que la imagen sepa a qué maquillaje pertenece)
    public function producto() {
        return $this->belongsTo(Product::class);
    }
}
