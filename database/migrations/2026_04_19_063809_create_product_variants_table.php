<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            
            // Conexión con el producto general (Ej: "Maquillaje Líquido Bissú")
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Detalles específicos de esta variante
            $table->string('color_nombre'); // Ej: "Tono 01 Piñón"
            $table->string('codigo_hex')->nullable(); // Opcional: para poner un circulito de color en la web (#FF5733)
            
            // El control financiero por cada color
            $table->decimal('precio_normal', 8, 2);
            $table->decimal('precio_descuento', 8, 2)->nullable(); // Si es nulo, no hay oferta
            $table->integer('stock'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
