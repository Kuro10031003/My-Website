<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('seen_at')->nullable(); // null = receiver has not read it
        });

        // Old messages count as read, so the badge does not start full.
        DB::table('messages')->update(['seen_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('seen_at');
        });
    }
};
