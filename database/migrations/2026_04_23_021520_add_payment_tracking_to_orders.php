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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('metodo_pago')->nullable()->after('estatus'); // ej: 'tarjeta', 'transferencia'
            $table->string('pago_id')->nullable()->after('metodo_pago'); // ID que te da el banco
            $table->string('pago_url')->nullable()->after('pago_id'); // Link para que el cliente pague si no lo hizo al instante
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
