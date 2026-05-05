<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Llenamos la tabla addresses y la conectamos a users
        Schema::table('addresses', function (Blueprint $table) {
            // Hacemos el user_id "nullable" para que un Invitado sin cuenta también pueda registrar a dónde se le enviará
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            $table->string('calle_y_numero')->after('user_id');
            $table->string('colonia')->after('calle_y_numero');
            $table->string('codigo_postal')->after('colonia');
            $table->string('ciudad')->after('codigo_postal');
            $table->string('estado')->after('ciudad');
            $table->text('referencias')->nullable()->after('estado');
        });

        // 2. Conectamos los Pedidos (orders) con las Direcciones
        Schema::table('orders', function (Blueprint $table) {
            // Si por si acaso se alcanzó a crear el campo de texto, lo borramos
            if (Schema::hasColumn('orders', 'direccion_envio')) {
                $table->dropColumn('direccion_envio');
            }
            // Conectamos la orden con la dirección real
            $table->foreignId('address_id')->nullable()->after('total')->constrained('addresses')->onDelete('set null');
        });
    }
};
