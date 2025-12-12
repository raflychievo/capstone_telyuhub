<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestEvent extends Model
{
    use HasFactory;

    protected $table = 'request_events';

    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'location',
        'event_time',
        'description',
        'organizer_name',
        'organizer_contact_number',
        'contact_person',
        'contact_number',
        'requires_registration',
        'registration_link',
        'social_media_link',
        'is_onsite',
        'status',
        'is_posted',
        'poster',
    ];

    /**
     * The user who submitted the event request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Users who bookmarked this event.
     */
    public function bookmarkedBy()
    {
        return $this->belongsToMany(User::class, 'event_user', 'event_id', 'user_id')
                    ->withTimestamps();
    }
}
