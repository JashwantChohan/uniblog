<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the comments table.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // The post this comment is on. If the post is deleted, its comments are deleted too.
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();

            // The author. If the user is deleted, their comments are deleted too.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('body');      // the comment text
            $table->timestamps();
        });
    }

    /**
     * Undo: delete the comments table.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
