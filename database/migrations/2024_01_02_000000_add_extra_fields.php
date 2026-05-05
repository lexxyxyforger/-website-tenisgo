<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add image_url, open_time, close_time to courts
        Schema::table('courts', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('image');
            $table->time('open_time')->default('08:00')->after('rating');
            $table->time('close_time')->default('22:00')->after('open_time');
        });

        // Add preferred_payment to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('preferred_payment')->nullable()->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'open_time', 'close_time']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('preferred_payment');
        });
    }
};
