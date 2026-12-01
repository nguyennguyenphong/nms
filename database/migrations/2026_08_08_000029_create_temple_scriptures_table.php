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
        if (! Schema::hasTable('temple_scriptures')) {
            Schema::create('temple_scriptures', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('category_id');
                $table->string('title', 500);
                $table->string('slug', 255)->unique();
                $table->string('author', 255)->nullable();
                $table->string('translator', 255)->nullable();
                $table->text('summary');
                $table->longText('content')->nullable()->comment('NULL when the scripture is only distributed as a PDF/EPUB file');
                $table->string('pdf_url', 255)->nullable();
                $table->unsignedBigInteger('pdf_file_size')->nullable();
                $table->unsignedInteger('pdf_page_count')->nullable();
                $table->string('epub_url', 255)->nullable();
                $table->string('cover_image', 255)->nullable();
                $table->unsignedInteger('download_count')->default(0);
                $table->unsignedInteger('view_count')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_public')->default(true);
                $table->boolean('is_downloaded')->default(true);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['category_id', 'slug', 'code'], 'temple_scriptures_idx');
                $table->foreign('category_id', 'fk_temple_scriptures_category')->references('id')->on('temple_scripture_categories')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_scriptures');
    }
};
