<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('post') && ! Schema::hasTable('posts')) {
            Schema::rename('post', 'posts');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('posts') && ! Schema::hasTable('post')) {
            Schema::rename('posts', 'post');
        }
    }
};
