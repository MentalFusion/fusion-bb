<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public static function getGuestRole(): self
    {
        return self::where('name', 'guest')->first();
    }

    public static function getRegisteredRole(): self
    {
        return self::where('name', 'registered')->first();
    }

    public static function getModeratorRole(): self
    {
        return self::where('name', 'moderator')->first();
    }

    public static function getAdminRole(): self
    {
        return self::where('name', 'admin')->first();
    }
}
