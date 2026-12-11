<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement(
                "ALTER TABLE reservas MODIFY COLUMN estado ENUM('solicitada','pendiente','confirmada','rechazada','cancelada','completada') DEFAULT 'solicitada'"
            );
        } else {
            // SQLite / PostgreSQL (tests y desarrollo local): estado como texto
            \Illuminate\Support\Facades\Schema::table('reservas', fn ($t) => $t->string('estado')->default('solicitada')->change());
        }
    }

    public function down(): void
    {
        if (in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement(
                "ALTER TABLE reservas MODIFY COLUMN estado ENUM('solicitada','pendiente','confirmada','rechazada','cancelada') DEFAULT 'solicitada'"
            );
        } else {
            // SQLite / PostgreSQL (tests y desarrollo local): estado como texto
            \Illuminate\Support\Facades\Schema::table('reservas', fn ($t) => $t->string('estado')->default('solicitada')->change());
        }
    }
};






