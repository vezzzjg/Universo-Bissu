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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            
            // Llave 1: Para usuarios registrados (puede ser nulo si es invitado)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            
            // Llave 2: Para invitados (Un código único que genera su navegador)
            $table->string('session_id')->nullable()->index();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
