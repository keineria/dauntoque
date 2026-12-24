<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Citas que el dueño agenda por teléfono o WhatsApp: el cliente puede no dar correo. */
    public function up(): void
    {
        Schema::table('citas', fn (Blueprint $table) => $table->string('cliente_correo')->nullable()->change());
    }

    public function down(): void
    {
        Illuminate\Support\Facades\DB::table('citas')->whereNull('cliente_correo')->update(['cliente_correo' => '']);
        Schema::table('citas', fn (Blueprint $table) => $table->string('cliente_correo')->nullable(false)->change());
    }
};
