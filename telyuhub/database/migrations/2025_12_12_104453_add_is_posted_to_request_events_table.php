<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->boolean('is_posted')->default(false)->after('status');
        });
    }

    public function down()
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->dropColumn('is_posted');
        });
    }
};
