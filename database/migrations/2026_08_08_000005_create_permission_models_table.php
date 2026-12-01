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
        if (! Schema::hasTable('permission_models')) {
            Schema::create('permission_models', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('model_id')->comment('FK to models.id (the model TYPE)');
                $table->unsignedBigInteger('permission_id');
                $table->unsignedBigInteger('record_id')->nullable()->comment('Optional: restrict to one specific row of that model');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'permission_id', 'model_id', 'record_id'], 'permission_models_idx');
                $table->foreign('model_id', 'fk_permission_models_model')->references('id')->on('models')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('permission_id', 'fk_permission_models_permission')->references('id')->on('permissions')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_models');
    }
};
