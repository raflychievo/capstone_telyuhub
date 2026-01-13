<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->string('pending_event_name')->nullable();
            $table->string('pending_event_type')->nullable();
            $table->string('pending_event_category')->nullable();
            $table->date('pending_event_date')->nullable();
            $table->time('pending_event_time')->nullable();
            $table->boolean('pending_is_onsite')->nullable();
            $table->string('pending_location')->nullable();
            $table->string('pending_organizer_name')->nullable();
            $table->string('pending_organizer_contact_number')->nullable();
            $table->text('pending_description')->nullable();
            $table->string('pending_supporting_doc_1')->nullable();
            $table->string('pending_supporting_doc_2')->nullable();
            $table->string('pending_poster')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->dropColumn([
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
                'pending_poster'
            ]);
        });
    }
};
