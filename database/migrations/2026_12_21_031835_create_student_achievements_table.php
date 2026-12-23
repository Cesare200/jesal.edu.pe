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
        Schema::create('student_achievements', function (Blueprint $table) {
            $table->id();
            $table->string('student_name', 191);
            $table->string('career', 191);
            $table->string('university', 191);
            $table->string('achievement_type', 50);
            $table->string('score', 80)->nullable();
            $table->unsignedSmallInteger('cohort_year');
            $table->string('photo_path', 191)->nullable();
            $table->text('photo_url')->nullable();
            $table->string('photo_alt', 191)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->boolean('show_on_home')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(
                ['is_published', 'show_on_home', 'sort_order'],
                'student_achievements_homepage_index',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_achievements');
    }
};
