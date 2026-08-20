<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('job_title')->nullable()->after('email');
            $table->string('organization')->nullable()->after('job_title');
            $table->string('industry')->nullable()->after('organization');
            $table->string('company_size')->nullable()->after('industry');
            $table->string('avatar_path')->nullable()->after('company_size');
            $table->string('google_id')->nullable()->unique()->after('avatar_path');
            $table->string('microsoft_id')->nullable()->unique()->after('google_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['job_title', 'organization', 'industry', 'company_size', 'avatar_path', 'google_id', 'microsoft_id']);
        });
    }
};
