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
        if (! Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External code, e.g. PERM-NEWS-CREATE');
                $table->string('permission_name', 255);
                $table->string('description', 255)->nullable();
                $table->string('resource', 255)->comment('e.g. news, events, donations');
                $table->string('action', 255)->comment('e.g. create, read, update, delete, approve, export');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['resource', 'action'], 'permissions_uq_resource_action');
                $table->index(['code', 'action', 'is_active'], 'permissions_idx_lookup');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
