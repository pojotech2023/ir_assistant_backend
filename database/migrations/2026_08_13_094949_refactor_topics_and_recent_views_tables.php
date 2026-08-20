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
        Schema::table('topics', function (Blueprint $table) {
            $table->renameColumn('name', 'title');
            $table->string('image_path')->nullable()->after('description');
        });

        Schema::table('recent_views', function (Blueprint $table) {
            $table->unsignedBigInteger('case_id')->nullable()->change();
            $table->foreignId('topic_id')->nullable()->after('case_id')->constrained('topics')->cascadeOnDelete();
        });

        Schema::table('favourites', function (Blueprint $table) {
            $table->unsignedBigInteger('case_id')->nullable()->change();
            $table->foreignId('topic_id')->nullable()->after('case_id')->constrained('topics')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favourites', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
            $table->dropColumn('topic_id');
            $table->unsignedBigInteger('case_id')->nullable(false)->change();
        });

        Schema::table('recent_views', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
            $table->dropColumn('topic_id');
            $table->unsignedBigInteger('case_id')->nullable(false)->change();
        });

        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn('image_path');
            $table->renameColumn('title', 'name');
        });
    }
};
