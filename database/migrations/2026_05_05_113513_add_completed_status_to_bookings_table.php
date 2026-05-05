<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('status')->change();
        });
        
        // Update status column to use string instead of enum to add 'completed'
        \DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'paid', 'cancelled', 'completed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            \DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending'");
        });
    }
};
