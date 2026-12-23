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
        Schema::create('virtual_desk_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('full_name', 191);
            $table->string('email', 191);
            $table->string('phone', 32)->nullable();
            $table->string('subject', 191);
            $table->text('description');
            $table->string('document_path', 191);
            $table->string('status', 32)->default('received');
            $table->string('assigned_area', 191)->nullable();
            // The existing WAMP users table uses MyISAM and cannot be referenced by a foreign key.
            $table->foreignId('assigned_to')->nullable()->index();
            $table->text('internal_notes')->nullable();
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'received_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('virtual_desk_requests');
    }
};
