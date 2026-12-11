<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** App "Botón enlace personalizado": los botones del dueño y sus clics por día (uno por fila y día, no uno por clic). */
    public function up(): void
    {
        Schema::create('botones_enlace', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nombre', 40);
            $table->string('url', 500);
            // Dirección corta propia: dauntoque.com/b/{codigo}
            $table->string('codigo', 16)->unique();
            $table->boolean('mostrar')->default(true);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->unsignedBigInteger('clics')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'orden']);
        });

        Schema::create('boton_clics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boton_id')->constrained('botones_enlace')->cascadeOnDelete();
            $table->date('dia');
            // Clics que vinieron desde el perfil y desde el enlace compartido por fuera (WhatsApp, Instagram...)
            $table->unsignedInteger('perfil')->default(0);
            $table->unsignedInteger('directo')->default(0);
            $table->unique(['boton_id', 'dia']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boton_clics');
        Schema::dropIfExists('botones_enlace');
    }
};
