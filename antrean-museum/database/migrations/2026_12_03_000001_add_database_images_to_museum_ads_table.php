<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('museum_ads', function (Blueprint $table) {
            $table->longText('image_data')->nullable();
            $table->string('image_mime', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('museum_ads', function (Blueprint $table) {
            $table->dropColumn(['image_data', 'image_mime']);
        });
    }
};
