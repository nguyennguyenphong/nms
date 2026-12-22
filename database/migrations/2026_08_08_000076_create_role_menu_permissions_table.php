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
        if (! Schema::hasTable('role_menu_permissions')) {
            Schema::create('role_menu_permissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('menu_id');
                $table->boolean('can_view')->default(true);
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();

                $table->unique(['role_id', 'menu_id'], 'role_menu_permissions_unique');
                $table->index(['role_id', 'is_active', 'can_view'], 'role_menu_permissions_idx');
                $table->foreign('role_id', 'fk_role_menu_permissions_role')
                    ->references('id')
                    ->on('role')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreign('menu_id', 'fk_role_menu_permissions_menu')
                    ->references('id')
                    ->on('temple_menus')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_menu_permissions');
    }
};
