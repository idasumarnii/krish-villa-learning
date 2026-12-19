<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('villa_profiles', function (Blueprint $table) {
            $table->text('maps_embed_url')
                ->nullable()
                ->after('maps_url');
        });
    }

    public function down(): void
    {
        Schema::table('villa_profiles', function (Blueprint $table) {
            $table->dropColumn('maps_embed_url');
        });
    }
};
