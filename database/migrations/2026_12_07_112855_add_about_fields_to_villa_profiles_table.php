
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('villa_profiles', function (Blueprint $table) {

            $table->string('about_title', 255)
                ->nullable();

            $table->text('about_description')
                ->nullable();

            $table->foreignId('about_image_id')
                ->nullable()
                ->constrained('villa_images')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('villa_profiles', function (Blueprint $table) {

            $table->dropForeign(['about_image_id']);

            $table->dropColumn([
                'about_title',
                'about_description',
                'about_image_id',
            ]);

        });
    }
};
