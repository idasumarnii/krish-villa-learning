<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Prevent migration if pending reservations still exist
        if (DB::table('reservations')
            ->where('status', 'pending')
            ->exists()) {

            throw new \RuntimeException(
                'Resolve all pending reservations before running this migration.'
            );
        }

        // Update reservation status options
        Schema::table('reservations', function (Blueprint $table) {

            $table->enum('status', [
                'confirmed',
                'cancelled',
                'checked_in',
                'checked_out'
            ])->default('confirmed')->change();

        });
    }

    public function down(): void
    {
        // Restore previous reservation status options
        Schema::table('reservations', function (Blueprint $table) {

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'checked_in',
                'checked_out'
            ])->default('pending')->change();

        });
    }
};
