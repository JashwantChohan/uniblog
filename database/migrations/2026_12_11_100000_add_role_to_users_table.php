<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a "role" column to the existing users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Every new user is a student unless we change it
            $table->string('role')->default('student');
        });
    }

    /**
     * Undo: remove the "role" column again.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
