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
        if (! Schema::hasTable('temple_galleries')) {
            Schema::create('temple_galleries', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('gallery_category_id')->comment('FK to temple_gallery_categories.id');
                $table->string('title', 255);
                $table->string('slug', 255)->unique();
                $table->text('description')->nullable();
                $table->longText('content')->nullable();
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->date('event_date')->nullable();
                $table->string('location', 255)->nullable();
                $table->string('photographer', 255)->nullable();
                $table->string('status', 50)->default('published')->comment('draft, published, archived');
                $table->boolean('is_featured')->default(false);
                $table->integer('display_order')->default(1);
                $table->unsignedInteger('view_count')->default(0);
                $table->unsignedInteger('like_count')->default(0);
                $table->unsignedInteger('share_count')->default(0);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();

                $table->index(['gallery_category_id', 'status', 'is_featured'], 'tg_cat_status_featured_idx');
                $table->index(['code', 'status'], 'tg_code_status_idx');
                $table->foreign('gallery_category_id', 'fk_tg_category')
                    ->references('id')
                    ->on('temple_gallery_categories')
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_galleries');
    }
};
