<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('history_articles') && Schema::hasColumn('history_articles', 'author_user_id')) {
            Schema::table('history_articles', function (Blueprint $table) {
                $table->dropConstrainedForeignId('author_user_id');
            });
        }

        Schema::dropIfExists('users');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally no-op: the app is admin-only; users table is not used.
    }
};
