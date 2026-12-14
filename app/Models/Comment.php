<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Only the text is fillable. post_id and user_id are set by the controller,
// never taken from the form.
#[Fillable(['body'])]
class Comment extends Model
{
    /**
     * A comment belongs to one post.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * A comment belongs to one user (its author).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
