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
        if (! Schema::hasTable('temple_gallery_categories')) {
            Schema::create('temple_gallery_categories', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('parent_id')->nullable()->comment('Self-referencing for hierarchy up to 3 levels');
                $table->string('gallery_category_name', 255)->comment('e.g. Khóa Tu Mùa Hè 2026, Đại Lễ Vu Lan');
                $table->string('slug', 255)->unique();
                $table->text('description')->nullable();
                $table->string('cover_image', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();

                $table->index(['code', 'is_active'], 'temple_gallery_categories_idx');
                $table->index(['parent_id', 'display_order'], 'tgc_parent_order_idx');
                $table->foreign('parent_id', 'fk_tgc_parent')
                    ->references('id')
                    ->on('temple_gallery_categories')
                    ->onUpdate('cascade')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_gallery_categories');
    }
};
