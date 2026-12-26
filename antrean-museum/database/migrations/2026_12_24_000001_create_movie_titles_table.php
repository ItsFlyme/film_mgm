<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_titles', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('movie_titles')->insert([
            ['title' => 'Eksplorasi Gunung Merapi', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Jejak Sejarah Nusantara', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Peradaban Kuno & Budaya', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_titles');
    }
};
