<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rbac_configuration')) {
            Schema::create('rbac_configuration', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('config_key');
                $table->text('config_value');
                $table->tinyInteger('user_visibility')->default(0)->comment('1= show, 0 = hide');
                $table->tinyInteger('status')->default(1);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('rbac_configuration')) {
            Schema::dropIfExists('rbac_configuration');
        }
    }
};