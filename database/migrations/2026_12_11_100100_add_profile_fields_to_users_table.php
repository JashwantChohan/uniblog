<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add profile columns to the existing users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // A short "about me". Can be empty.
            $table->text('bio')->nullable();

            // The picture's file path, e.g. "avatars/abc123.jpg". Can be empty.
            $table->string('profile_picture')->nullable();
        });
    }

    /**
     * Undo: remove both columns again.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bio', 'profile_picture']);
        });
    }
};
