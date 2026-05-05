<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Añadimos la columna booleana (verdadero/falso), por defecto apagada
            $table->boolean('es_estrella')->default(false)->after('acerca_de');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('es_estrella');
        });
    }
};
