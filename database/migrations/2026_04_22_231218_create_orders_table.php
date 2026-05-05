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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Conectamos el pedido con el cliente que lo hizo
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // El total a pagar (10 dígitos en total, 2 decimales)
            $table->decimal('total', 10, 2);
            
            // Estatus del pedido (pendiente, pagado, enviado, entregado, cancelado)
            $table->string('estatus')->default('pendiente'); 
            
            $table->timestamps(); // Guarda la fecha y hora exacta de la compra
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
