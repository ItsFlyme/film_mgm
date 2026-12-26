<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->timestamp('called_at')->nullable()->after('status');
        });

        DB::table('queues')
            ->where('status', 'called')
            ->whereNull('called_at')
            ->update(['called_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->dropColumn('called_at');
        });
    }
};
