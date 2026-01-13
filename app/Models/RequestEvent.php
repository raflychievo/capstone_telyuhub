<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RequestEvent extends Model
{
    use HasFactory;

    protected $table = 'request_events';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'event_category',
        'event_date',
        'event_time',
        'is_onsite',
        'location',
        'organizer_name',
        'organizer_contact_number',
        'description',
        'supporting_doc_1',
        'supporting_doc_2',
        'status',
        'rejection_reason',
        'is_posted',
        'poster',
        'edit_request_pending',
        'edit_rejection_reason',
        'pending_event_name',
        'pending_event_type',
        'pending_event_category',
        'pending_event_date',
        'pending_event_time',
        'pending_is_onsite',
        'pending_location',
        'pending_organizer_name',
        'pending_organizer_contact_number',
        'pending_description',
        'pending_supporting_doc_1',
        'pending_supporting_doc_2',
        'pending_poster',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'datetime:H:i',
        'is_onsite' => 'boolean',
        'is_posted' => 'boolean',
        'edit_request_pending' => 'boolean',
        'pending_is_onsite' => 'boolean',
        'pending_event_date' => 'date',
        'pending_event_time' => 'datetime:H:i',
    ];

    /**
     * Scope: publicly visible events
     */
    public function scopePublic($query)
    {
        return $query
            ->where('status', 'approved')
            ->where('is_posted', true);
    }

    /**
     * Combined Date + Time accessor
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
     * Status helpers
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
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookmarkedBy()
    {
        return $this->belongsToMany(
            User::class,
            'event_user',
            'event_id',
            'user_id'
        )->withTimestamps();
    }

    /**
     * Helpers
     */
    public function getIsRejectedAttribute(): bool
    {
        return $this->status === 'rejected';
    }

    public function getIsEditRejectedAttribute(): bool
    {
        return !$this->edit_request_pending
            && !is_null($this->edit_rejection_reason);
    }
}
