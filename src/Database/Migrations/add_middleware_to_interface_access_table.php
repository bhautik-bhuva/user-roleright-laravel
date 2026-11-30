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
        if (Schema::hasTable('interface_access') && !Schema::hasColumn('interface_access', 'middleware')) {
            Schema::table('interface_access', function (Blueprint $table) {
                $table->string('middleware', 255)->nullable()->after('access_type');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('interface_access') && Schema::hasColumn('interface_access', 'middleware')) {
            Schema::table('interface_access', function (Blueprint $table) {
                $table->dropColumn('middleware');
            });
        }
    }
};

