<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('event_name');
            $table->string('event_type');
            $table->string('location');
            $table->time('event_time');

            $table->boolean('is_bookmark')->default(false);
            $table->boolean('is_onsite')->default(true);

            $table->string('contact_person');
            $table->string('contact_number');

            $table->string('organizer_name');
            $table->string('organizer_contact_number');

            $table->string('instagram')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
