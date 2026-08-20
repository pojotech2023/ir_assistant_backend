<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('case_no')->nullable();
            $table->string('court')->nullable();
            $table->date('award_date')->nullable();
            $table->string('industry')->nullable();
            $table->string('employment_type')->nullable();
            $table->string('outcome')->nullable();
            $table->text('summary')->nullable();
            $table->longText('facts')->nullable();
            $table->longText('issues')->nullable();
            $table->longText('decision')->nullable();
            $table->longText('principles')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
