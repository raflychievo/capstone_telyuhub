<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\RequestEvent;
use Illuminate\Support\Str;

class RequestEventFactory extends Factory
{
    protected $model = RequestEvent::class;

    public function definition()
    {
        $isOnsite = $this->faker->boolean;
        $eventDate = $this->faker->dateTimeBetween('now', '+3 months');
        $eventTime = $this->faker->dateTimeThisMonth;

        return [
            'user_id' => 3, // all events belong to user 3
            'event_name' => $this->faker->sentence(3),
            'event_type' => $this->faker->randomElement(['workshop','seminar','competition','other']),
            'event_category' => $this->faker->randomElement(['campus','student_organization','ukm']),
            'event_date' => $eventDate->format('Y-m-d'),
            'event_time' => $eventTime->format('H:i:s'),
            'is_onsite' => $isOnsite,
            'location' => $isOnsite ? $this->faker->address : null,
            'organizer_name' => $this->faker->company,
            'organizer_contact_number' => $this->faker->phoneNumber,
            'description' => $this->faker->paragraph,
            'supporting_doc_1' => 'dummy.pdf', // not nullable
            'supporting_doc_2' => null,
            'status' => $this->faker->randomElement(['pending','approved','rejected']),
            'rejection_reason' => null,
            'is_posted' => 0,
            'poster' => null,
            'edit_request_pending' => 0,
            'pending_event_name' => null,
            'pending_event_type' => null,
            'pending_event_category' => null,
            'pending_event_date' => null,
            'pending_event_time' => null,
            'pending_is_onsite' => 0,
            'pending_location' => null,
            'pending_organizer_name' => null,
            'pending_organizer_contact_number' => null,
            'pending_description' => null,
            'pending_supporting_doc_1' => null,
            'pending_supporting_doc_2' => null,
            'pending_poster' => null,
        ];
    }
}
