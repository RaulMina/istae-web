<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nombres y apellidos de los autores de cada artículo científico.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('proyectos', 'autores')) {
            Schema::table('proyectos', function (Blueprint $table) {
                $table->string('autores', 1000)->nullable()->after('name_py');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('proyectos', 'autores')) {
            Schema::table('proyectos', function (Blueprint $table) {
                $table->dropColumn('autores');
            });
        }
    }
};
