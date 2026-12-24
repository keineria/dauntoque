<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Desde cuándo se le vuelve a sugerir la verificación en dos pasos a quien dijo "ahora no" (App\Support\DosPasos). */
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->timestamp('dos_pasos_recordar_en')->nullable()->after('dos_pasos_activo_en'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('dos_pasos_recordar_en'));
    }
};
