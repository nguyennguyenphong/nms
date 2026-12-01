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
        if (! Schema::hasTable('temple_notification_categories')) {
            Schema::create('temple_notification_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->string('notification_category_name', 255);
                $table->string('icon', 255)->nullable();
                $table->text('description')->nullable();
                $table->integer('display_order')->default(1);
                $table->unsignedInteger('version')->default(1);
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active'], 'temple_notification_categories_idx');
                $table->foreign('parent_id', 'fk_temple_notification_categories_parent')->references('id')->on('temple_notification_categories')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_notification_categories');
    }
};
