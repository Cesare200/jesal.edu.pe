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
        Schema::table('content_pages', function (Blueprint $table) {
            $table->string('menu_group', 40)->nullable();
            $table->string('menu_subgroup', 60)->nullable();
            $table->unsignedSmallInteger('menu_order')->default(0);
            $table->boolean('show_in_menu')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_pages', function (Blueprint $table) {
            $table->dropColumn([
                'menu_group',
                'menu_subgroup',
                'menu_order',
                'show_in_menu',
            ]);
        });
    }
};
