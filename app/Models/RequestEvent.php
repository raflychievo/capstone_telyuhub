<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RequestEvent extends Model
{
    use HasFactory;

    protected $table = 'request_events';

    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'location',

        'event_date',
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
     * Cast attributes
     */
    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'datetime:H:i',
        'requires_registration' => 'boolean',
        'is_onsite' => 'boolean',
        'is_posted' => 'boolean',
    ];

    /**
     * 🔥 Combined Date + Time (SAFE & REUSABLE)
     */
    public function getEventDateTimeAttribute(): ?Carbon
    {
        if (!$this->event_date || !$this->event_time) {
            return null;
        }

        return Carbon::createFromFormat(
            'Y-m-d H:i',
            $this->event_date->format('Y-m-d') . ' ' . $this->event_time->format('H:i')
        );
    }

    /**
     * 🔥 Convenience helpers (OPTIONAL but useful)
     */
    public function getIsUpcomingAttribute(): bool
    {
        return $this->event_date_time
            ? $this->event_date_time->isFuture()
            : false;
    }

    public function getIsPastAttribute(): bool
    {
        return $this->event_date_time
            ? $this->event_date_time->isPast()
            : false;
    }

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
        return $this->belongsToMany(
            User::class,
            'event_user',
            'event_id',
            'user_id'
        )->withTimestamps();
    }
}
