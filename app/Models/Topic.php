<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Topic extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'board_id',
        'user_id',
        'is_pinned',
        'is_locked',
        'views_count',
        'posts_count',
        'last_post_id',
        'last_post_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
            'last_post_at' => 'datetime',
        ];
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function firstPost(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'id', 'topic_id')->where('is_first_post', true);
    }

    public function lastPost(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'last_post_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($topic) {
            if (empty($topic->slug)) {
                $topic->slug = Str::slug($topic->title) . '-' . Str::random(6);
            }
        });

        static::updating(function ($topic) {
            if ($topic->isDirty('title') && empty($topic->slug)) {
                $topic->slug = Str::slug($topic->title) . '-' . Str::random(6);
            }
        });
    }

    public function incrementViewsCount()
    {
        $this->increment('views_count');
    }

    public function updatePostsCount()
    {
        $this->posts_count = $this->posts()->count();
        $this->save();
    }

    public function updateLastPost()
    {
        $lastPost = $this->posts()->latest()->first();
        if ($lastPost) {
            $this->last_post_id = $lastPost->id;
            $this->last_post_at = $lastPost->created_at;
            $this->save();
        }
    }
}
