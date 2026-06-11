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
        Schema::table('songs', function (Blueprint $table) {
            if (! Schema::hasColumn('songs', 'title')) {
                $table->string('title')->after('id');
            }
            if (! Schema::hasColumn('songs', 'artist')) {
                $table->string('artist')->nullable()->after('title');
            }
            if (! Schema::hasColumn('songs', 'key')) {
                $table->string('key')->nullable()->after('artist');
            }
            if (! Schema::hasColumn('songs', 'notes')) {
                $table->text('notes')->nullable()->after('key');
            }
        });

        Schema::table('service_song', function (Blueprint $table) {
            if (! Schema::hasColumn('service_song', 'service_id')) {
                $table->foreignId('service_id')->after('id')->constrained()->onDelete('cascade');
            }
            if (! Schema::hasColumn('service_song', 'song_id')) {
                $table->foreignId('song_id')->after('service_id')->constrained()->onDelete('cascade');
            }
            if (! Schema::hasColumn('service_song', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('song_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_song', function (Blueprint $table) {
            if (Schema::hasColumn('service_song', 'song_id')) {
                $table->dropForeign(['song_id']);
                $table->dropColumn('song_id');
            }
            if (Schema::hasColumn('service_song', 'service_id')) {
                $table->dropForeign(['service_id']);
                $table->dropColumn('service_id');
            }
            if (Schema::hasColumn('service_song', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn(['title', 'artist', 'key', 'notes']);
        });
    }
};
