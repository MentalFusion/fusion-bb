<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'topic_id',
        'user_id',
        'content',
        'is_first_post',
    ];

    protected function casts(): array
    {
        return [
            'is_first_post' => 'boolean',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($post) {
            $post->topic->updatePostsCount();
            $post->topic->updateLastPost();
        });

        static::deleted(function ($post) {
            $post->topic->updatePostsCount();
            $post->topic->updateLastPost();
        });
    }
}
