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
        if (Schema::hasTable('module_action')) {
            Schema::table('module_action', function (Blueprint $table) {
                if (Schema::hasColumn('module_action', 'created_date')) {
                    $table->dropColumn('created_date');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('module_action')) {
            Schema::table('module_action', function (Blueprint $table) {
                if (!Schema::hasColumn('module_action', 'created_date')) {
                    $table->dateTime('created_date')->default(now())->useCurrentOnUpdate();
                }
            });
        }
    }
};
