<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->string('poster')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('request_events', function (Blueprint $table) {
            $table->dropColumn('poster');
        });
    }
};
