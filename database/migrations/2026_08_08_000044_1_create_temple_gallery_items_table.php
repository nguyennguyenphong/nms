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
        if (! Schema::hasTable('temple_gallery_items')) {
            Schema::create('temple_gallery_items', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('gallery_id')->comment('FK to temple_galleries.id');
                $table->string('slug', 255)->nullable();
                $table->string('title', 255)->nullable();
                $table->text('description')->nullable();
                $table->string('media_type')->default('image');
                $table->string('file_path', 255)->comment('Storage path or external video URL');
                $table->unsignedBigInteger('file_size')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['gallery_id', 'code', 'is_active'], 'temple_gallery_items_idx');
                $table->foreign('gallery_id', 'fk_gallery_items_gallery')->references('id')->on('temple_galleries')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_gallery_items');
    }
};
