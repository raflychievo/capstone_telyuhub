<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RequestEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        /* ================= ADMIN ================= */
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        /* ================= NORMAL USER ================= */
        $user = User::firstOrCreate(
            ['email' => 'user3@example.com'],
            [
                'name' => 'Dummy User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );

        /* ================= OPTIONS ================= */
        $statuses   = ['approved', 'pending', 'rejected'];
        $eventTypes = ['seminar', 'workshop', 'competition', 'webinar', 'other'];
        $categories = ['campus', 'student_organization', 'ukm'];

        /* ================= EVENTS ================= */
        foreach (range(1, 10) as $i) {

            $status = $faker->randomElement($statuses);
            $isApproved = $status === 'approved';

            $hasEditRequest = $faker->boolean(40);

            RequestEvent::create([

                'user_id' => $user->id,

                'event_name'     => ucfirst($faker->words(rand(2, 4), true)),
                'event_type'     => $faker->randomElement($eventTypes),
                'event_category' => $faker->randomElement($categories),
                'event_date'     => $faker->dateTimeBetween('-1 month', '+3 months')->format('Y-m-d'),
                'event_time'     => $faker->time('H:i:s'),
                'is_onsite'      => $faker->boolean,
                'location'       => $faker->boolean ? $faker->address : null,
                'organizer_name' => $faker->company,
                'organizer_contact_number' => $faker->phoneNumber,
                'description'    => $faker->paragraph,

                /* ===== REQUIRED FILES ===== */
                'supporting_doc_1' => 'dummy.pdf',
                'supporting_doc_2' => $faker->boolean ? 'dummy2.pdf' : null,

                /* ===== STATUS ===== */
                'status' => $status,
                'rejection_reason' => $status === 'rejected'
                    ? $faker->sentence
                    : null,

                /* ===== POSTING ===== */
                'is_posted' => $isApproved ? $faker->boolean : false,
                'poster'    => $isApproved && $faker->boolean
                    ? 'dummy_poster.jpg'
                    : null,

                /* ===== EDIT REQUEST SYSTEM ===== */
                'edit_request_pending' => $hasEditRequest,

                /* ===== PENDING VALUES (ONLY IF EDIT EXISTS) ===== */
                'pending_event_name' => $hasEditRequest
                    ? ucfirst($faker->words(rand(2, 4), true))
                    : null,

                'pending_event_type' => $hasEditRequest
                    ? $faker->randomElement($eventTypes)
                    : null,

                'pending_event_category' => $hasEditRequest
                    ? $faker->randomElement($categories)
                    : null,

                'pending_event_date' => $hasEditRequest
                    ? $faker->dateTimeBetween('-1 month', '+3 months')->format('Y-m-d')
                    : null,

                'pending_event_time' => $hasEditRequest
                    ? $faker->time('H:i:s')
                    : null,

                'pending_is_onsite' => $hasEditRequest
                    ? $faker->boolean
                    : null,

                'pending_location' => $hasEditRequest
                    ? ($faker->boolean ? $faker->address : null)
                    : null,

                'pending_organizer_name' => $hasEditRequest
                    ? $faker->company
                    : null,

                'pending_organizer_contact_number' => $hasEditRequest
                    ? $faker->phoneNumber
                    : null,

                'pending_description' => $hasEditRequest
                    ? $faker->paragraph
                    : null,

                'pending_supporting_doc_1' => $hasEditRequest
                    ? 'dummy_pending1.pdf'
                    : null,

                'pending_supporting_doc_2' => $hasEditRequest
                    ? 'dummy_pending2.pdf'
                    : null,

                'pending_poster' => $hasEditRequest
                    ? 'dummy_pending_poster.jpg'
                    : null,
            ]);
        }
    }
}
