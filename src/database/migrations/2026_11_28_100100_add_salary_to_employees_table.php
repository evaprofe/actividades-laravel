<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade el campo salary después de emp_hire_date (actividad 4, paso 2).
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->float('salary')->after('emp_hire_date');
        });
    }

    /**
     * Deshace la migración: quita el campo.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('salary');
        });
    }
};
