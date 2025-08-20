<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Board extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'sort_order',
        'parent_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Board::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Board::class, 'parent_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($board) {
            if (empty($board->slug)) {
                $board->slug = Str::slug($board->name);
            }
        });

        static::updating(function ($board) {
            if ($board->isDirty('name') && empty($board->slug)) {
                $board->slug = Str::slug($board->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRootBoards($query)
    {
        return $query->whereNull('parent_id');
    }

    public function getTopicsCountAttribute()
    {
        return $this->topics()->count();
    }

    public function getPostsCountAttribute()
    {
        return Post::whereHas('topic', function ($query) {
            $query->where('board_id', $this->id);
        })->count();
    }
}
