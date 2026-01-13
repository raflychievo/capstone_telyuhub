<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('event_name');
            $table->string('event_type');

            // Event category
            $table->enum('event_category', [
                'campus',
                'student_organization',
                'ukm'
            ]);

            $table->string('location')->nullable();
            $table->time('event_time');
            $table->text('description')->nullable();

            $table->string('organizer_name');
            $table->string('organizer_contact_number')->nullable();

            $table->string('contact_person')->nullable();
            $table->string('contact_number')->nullable();

            $table->boolean('requires_registration')->default(false);
            $table->string('registration_link')->nullable();
            $table->string('social_media_link')->nullable();
            $table->boolean('is_onsite')->default(true);

            // Supporting documents
            $table->string('supporting_doc_1')->nullable();
            $table->string('supporting_doc_2')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->string('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_events');
    }
};
