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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                            // ID auto incremental
            $table->string('name');                  // Texto corto
            $table->text('description')->nullable(); // Texto largo, puede ser nulo
            $table->integer('order')->default(0);    // Entero
            $table->decimal('price', 8, 2)->default(0.00); // Decimal con 2 decimales
            $table->boolean('active')->default(true);      // Booleano
            $table->date('available_from')->nullable();   // Fecha
            $table->time('available_until')->nullable();  // Hora
            $table->binary('image')->nullable();          // BLOB / binario
            $table->timestamps();                         // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
