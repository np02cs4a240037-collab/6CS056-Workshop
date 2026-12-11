<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Workshop 2 validation treats students.address, students.date_of_birth and
 * courses.description as optional. Only needed if your Week 1 migrations made
 * them NOT NULL. Safe to delete if your columns are already nullable.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('address', 500)->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('address', 500)->nullable(false)->change();
            $table->date('date_of_birth')->nullable(false)->change();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->text('description')->nullable(false)->change();
        });
    }
};
