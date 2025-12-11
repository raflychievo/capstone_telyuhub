<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'location',
        'event_time',
        'is_bookmark',
        'is_onsite',
        'contact_person',
        'contact_number',
        'organizer_name',
        'organizer_contact_number',
        'instagram'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
