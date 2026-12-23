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
        Schema::create('virtual_desk_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('virtual_desk_request_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('action', 32);
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32)->nullable();
            $table->string('from_area', 191)->nullable();
            $table->string('to_area', 191)->nullable();
            $table->timestamps();

            $table->index(['virtual_desk_request_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('virtual_desk_activities');
    }
};
