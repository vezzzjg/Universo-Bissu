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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion')->nullable(); // nullable() permite que un producto no tenga descripción si no quieres
        $table->decimal('precio', 8, 2); // 8 dígitos en total, 2 para los centavos (ej: 999999.99)
        $table->integer('stock'); // Cuántas piezas tienes disponibles
        $table->string('imagen')->nullable(); // Aquí guardaremos el nombre o ruta de la foto del producto
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
