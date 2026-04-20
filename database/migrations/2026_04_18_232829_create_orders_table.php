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
        // El ID del usuario. "nullable()" es el truco para permitir compras de invitados sin cuenta.
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
        
        // Datos obligatorios para cualquier compra (registrado o invitado)
        // Datos de contacto y envío separados para mejor logística
        $table->string('email_contacto');
        $table->string('nombre_recibe'); // Quién recibe el paquete
        $table->string('telefono'); // Para la paquetería
        $table->string('codigo_postal');
        $table->text('direccion_completa'); // Calle, número exterior/interior, colonia
        $table->decimal('total', 8, 2);
        
        // Para que tú como Admin sepas en qué va el envío
        $table->string('estado')->default('pendiente'); 
        
        $table->timestamps();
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
