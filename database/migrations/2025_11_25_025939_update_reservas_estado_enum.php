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
        // Actualizar el enum para incluir nuevos estados
        if (in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'])) {
            \DB::statement("ALTER TABLE reservas MODIFY COLUMN estado ENUM('solicitada', 'pendiente', 'confirmada', 'rechazada', 'cancelada') DEFAULT 'solicitada'");
        } else {
            // SQLite / PostgreSQL (tests y desarrollo local): estado como texto
            \Illuminate\Support\Facades\Schema::table('reservas', fn ($t) => $t->string('estado')->default('solicitada')->change());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'])) {
            \DB::statement("ALTER TABLE reservas MODIFY COLUMN estado ENUM('pendiente', 'confirmada', 'cancelada') DEFAULT 'confirmada'");
        } else {
            // SQLite / PostgreSQL (tests y desarrollo local): estado como texto
            \Illuminate\Support\Facades\Schema::table('reservas', fn ($t) => $t->string('estado')->default('solicitada')->change());
        }
    }
};
