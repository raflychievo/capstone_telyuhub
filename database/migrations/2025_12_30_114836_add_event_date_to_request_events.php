<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->date('event_date')->nullable()->after('location');
        });

        DB::table('request_events')->update([
            'event_date' => DB::raw('DATE(created_at)')
        ]);

        Schema::table('request_events', function (Blueprint $table) {
            $table->date('event_date')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->dropColumn('event_date');
        });
    }
};
