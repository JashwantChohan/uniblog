<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename the normal role from "student" to "user".
     * We don't edit the old role migration because it has already run.
     */
    public function up(): void
    {
        // 1. New accounts get "user" instead of "student"
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });

        // 2. Update the accounts that already exist
        DB::table('users')->where('role', 'student')->update(['role' => 'user']);
    }

    /**
     * Undo: put "student" back.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->change();
        });

        DB::table('users')->where('role', 'user')->update(['role' => 'student']);
    }
};
