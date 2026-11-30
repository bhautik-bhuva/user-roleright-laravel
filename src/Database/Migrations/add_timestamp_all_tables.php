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
            Schema::table('module_action', function (Blueprint $table)  {
                if (!Schema::hasColumn('module_action', 'created_at')) {
                    $table->timestamp('created_at')->useCurrent();
                    
                }
                if (!Schema::hasColumn('module_action', 'updated_at')) {
                    $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                } 
            });
        }
        if (Schema::hasTable('roles')) {
            Schema::table('roles', function (Blueprint $table)  {
                if (!Schema::hasColumn('roles', 'created_at')) {
                    $table->timestamp('created_at')->useCurrent();
                }
                if (!Schema::hasColumn('roles', 'updated_at')) {
                    $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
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
            Schema::table('module_action', function (Blueprint $table)  {
                $columnsToDrop = [];
                if (Schema::hasColumn('module_action', 'updated_at')) {
                    $columnsToDrop[] = 'updated_at';
                }
                if (Schema::hasColumn('module_action', 'created_at')) {
                    $columnsToDrop[] = 'created_at';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
        if (Schema::hasTable('roles')) {
            Schema::table('roles', function (Blueprint $table)  {
                $columnsToDrop = [];
                if (Schema::hasColumn('roles', 'updated_at')) {
                    $columnsToDrop[] = 'updated_at';
                }
                if (Schema::hasColumn('roles', 'created_at')) {
                    $columnsToDrop[] = 'created_at';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
    }
};
