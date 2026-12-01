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
        if (! Schema::hasTable('temple_news')) {
            Schema::create('temple_news', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('category_id');
                $table->string('title', 500);
                $table->string('slug', 255)->unique();
                $table->text('summary');
                $table->longText('content');
                $table->string('video_url', 500)->nullable();
                $table->unsignedBigInteger('author_id')->comment('FK to users.id');
                $table->tinyInteger('priority_level')->default(1)->comment('0=low, 1=normal, 2=high');
                $table->unsignedInteger('view_count')->default(0);
                $table->unsignedInteger('share_count')->default(0);
                $table->unsignedInteger('comment_count')->default(0)->comment('Denormalized cache, kept in sync by application');
                $table->unsignedInteger('like_count')->default(0)->comment('Denormalized cache, kept in sync by application');
                $table->string('status', 50)->default('draft');
                $table->unsignedInteger('version')->default(1);
                $table->timestamp('published_at')->nullable()->default(null);
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['category_id', 'author_id', 'code', 'status', 'published_at'], 'temple_news_idx');
                $table->foreign('category_id', 'fk_temple_news_category')->references('id')->on('temple_news_categories')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('author_id', 'fk_temple_news_author')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_news');
    }
};
