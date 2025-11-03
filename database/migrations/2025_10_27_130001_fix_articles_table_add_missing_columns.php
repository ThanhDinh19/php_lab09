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
        // If table doesn't exist, create it (safe fallback)
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('body');
                $table->string('image_path')->nullable();
                $table->timestamps();
            });
            return;
        }

        // Add missing columns if they don't exist. Avoid adding constraints (like unique)
        // which can fail on existing data; keep operations additive and safe for SQLite.
        if (! Schema::hasColumn('articles', 'title')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->string('title')->nullable();
            });
        }

        if (! Schema::hasColumn('articles', 'body')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->text('body')->nullable();
            });
        }

        if (! Schema::hasColumn('articles', 'image_path')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->string('image_path')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles', 'image_path')) {
                $table->dropColumn('image_path');
            }
            if (Schema::hasColumn('articles', 'body')) {
                $table->dropColumn('body');
            }
            if (Schema::hasColumn('articles', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
