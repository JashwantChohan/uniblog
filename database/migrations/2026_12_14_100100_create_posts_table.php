<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the posts table.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // The author. If the user is deleted, their posts are deleted too.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // The category. A category can't be deleted while it still has posts.
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('title');
            $table->text('body');      // the article text (long content)
            $table->timestamps();      // created_at = the "published" date
        });
    }

    /**
     * Undo: delete the posts table.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
