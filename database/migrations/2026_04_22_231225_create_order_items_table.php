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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // 1. ¿A qué pedido pertenece esta línea del ticket?
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            
            // 2. ¿Qué tono exacto compró? (Conectamos con la variante, no con el producto general)
            $table->foreignId('product_variant_id')->constrained('product_variants')->onDelete('cascade');
            
            // 3. ¿Cuántas piezas de este tono se llevó?
            $table->integer('cantidad');
            
            // 4. El precio "Congelado" al momento de dar clic en comprar
            $table->decimal('precio_unitario', 10, 2); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
