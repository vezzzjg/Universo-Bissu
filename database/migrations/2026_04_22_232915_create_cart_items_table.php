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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            // ¿A qué cesta pertenece este artículo?
            $table->foreignId('cart_id')->constrained('carts')->onDelete('cascade');
            
            // ¿Qué variante exacta (tono) metió al carrito?
            $table->foreignId('product_variant_id')->constrained('product_variants')->onDelete('cascade');
            
            // ¿Cuántos quiere de este tono?
            $table->integer('cantidad')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
