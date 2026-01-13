<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequestEvent;

class RequestEventSeeder extends Seeder
{
    public function run()
    {
        // Generate 10 dummy events
        RequestEvent::factory()->count(10)->create();
    }
}
