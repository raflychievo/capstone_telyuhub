<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestEvent extends Model
{
    use HasFactory;

    // Specify the table explicitly (optional if following Laravel convention)
    protected $table = 'request_events';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'location',
        'event_time',
        'description',
        'organizer_name',
        'organizer_contact_number',
        'is_onsite',
        'status',
    ];

    /**
     * The user who submitted the request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
