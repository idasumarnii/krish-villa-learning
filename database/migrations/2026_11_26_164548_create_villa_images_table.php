<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villa_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('villa_profile_id')
                  ->constrained('villa_profiles')
                  ->cascadeOnDelete();

            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->boolean('is_primary')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('villa_images');
    }
};
