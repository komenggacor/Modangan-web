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
        Schema::table('history_articles', function (Blueprint $table) {
            $table->string('author_name')->nullable()->after('slug');
        });

        Schema::table('history_articles', function (Blueprint $table) {
            if (Schema::hasColumn('history_articles', 'author_user_id')) {
                $table->dropConstrainedForeignId('author_user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('history_articles', function (Blueprint $table) {
            if (Schema::hasColumn('history_articles', 'author_name')) {
                $table->dropColumn('author_name');
            }
        });

        Schema::table('history_articles', function (Blueprint $table) {
            if (!Schema::hasColumn('history_articles', 'author_user_id')) {
                $table->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            }
        });
    }
};
