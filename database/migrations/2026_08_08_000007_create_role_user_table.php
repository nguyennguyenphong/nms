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
        if (! Schema::hasTable('role_user')) {
            Schema::create('role_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('role_id');
                $table->timestamp('assigned_at')->useCurrent();
                $table->unsignedBigInteger('assigned_by')->nullable();
                $table->timestamp('revoked_at')->nullable()->default(null);
                $table->unsignedBigInteger('revoked_by')->nullable();
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['user_id', 'role_id', 'is_active'], 'role_user_idx');
                $table->foreign('user_id', 'fk_role_user_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('role_id', 'fk_role_user_role')->references('id')->on('role')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_user');
    }
};
