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
        if (!Schema::hasTable('role_action')) {
            Schema::create('role_action', function (Blueprint $table) {
                $table->id();
                $table->integer('role_id')->unsigned();
                $table->integer('action_id')->unsigned();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('role_action')) {
            Schema::dropIfExists('role_action');
        }
    }
};
