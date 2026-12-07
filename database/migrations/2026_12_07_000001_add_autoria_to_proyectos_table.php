<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega la autoría (Docente / Estudiante) de los artículos científicos
     * y permite guardar artículos sin foto de autor ni enlace.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('proyectos', 'autoria')) {
            Schema::table('proyectos', function (Blueprint $table) {
                // Los registros existentes son de docentes.
                $table->string('autoria', 20)->default('Docente')->after('tipo_trabajo');
            });
        }

        // Sin doctrine/dbal, ->change() no está disponible: se usa SQL directo (MySQL/MariaDB).
        DB::statement('ALTER TABLE proyectos MODIFY img_autor VARCHAR(1000) NULL');
        DB::statement('ALTER TABLE proyectos MODIFY link_py VARCHAR(1000) NULL');
    }

    public function down(): void
    {
        if (Schema::hasColumn('proyectos', 'autoria')) {
            Schema::table('proyectos', function (Blueprint $table) {
                $table->dropColumn('autoria');
            });
        }
    }
};
