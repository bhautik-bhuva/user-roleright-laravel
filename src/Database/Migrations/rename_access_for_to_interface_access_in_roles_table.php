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
        if (Schema::hasColumn('roles', 'access_for')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->renameColumn('access_for', 'interface_access');
            });
        }
    }

    /**
     * Reverse the migrations.t
     */
    public function down(): void
    {
        if (Schema::hasColumn('roles', 'interface_access')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->renameColumn('interface_access', 'access_for');
            });
        }
    }
};
