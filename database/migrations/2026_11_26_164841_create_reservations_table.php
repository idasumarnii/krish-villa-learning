<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code')->unique();

            $table->foreignId('guest_id')
                  ->constrained('guests')
                  ->restrictOnDelete();

            $table->foreignId('room_id')
                  ->constrained('rooms')
                  ->restrictOnDelete();

            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('number_of_guests');

            $table->decimal('price_per_night', 12, 2);
            $table->decimal('total_price', 12, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'checked_in',
                'checked_out'
            ])->default('pending');

            $table->text('special_request')->nullable();

            $table->timestamps();

            $table->index([
                'room_id',
                'check_in',
                'check_out',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
