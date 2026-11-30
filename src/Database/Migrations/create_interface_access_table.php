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
        if (!Schema::hasTable('interface_access')) {
            Schema::create('interface_access', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50); 
                $table->set('access_type', ['backend','frontend','api'])->comment('backend,frontend,api');
                $table->string('middleware', 255)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('interface_access')) {
            Schema::dropIfExists('interface_access');
        }
    }
};
