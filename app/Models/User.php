<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'is_admin',
        'phone_number',
    ];

    /**
     * Attributes hidden in arrays / JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Relationship: User has many events.
     */
    public function events()
    {
        return $this->hasMany(RequestEvent::class);
    }

    /**
     * Helper: Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function bookmarks()
    {
        return $this->belongsToMany(RequestEvent::class, 'event_user', 'user_id', 'event_id')->withTimestamps();
    }
}
