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
        if (! Schema::hasTable('buddhism_posts')) {
            Schema::create('buddhism_posts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('category_id');
                $table->string('title', 500);
                $table->string('slug', 500)->unique();
                $table->text('summary');
                $table->longText('content');
                $table->unsignedBigInteger('author_id')->comment('FK to users.id');
                $table->unsignedInteger('view_count')->default(0);
                $table->string('status')->default('draft');
                $table->timestamp('published_at')->nullable()->default(null);
                $table->string('thumbnail', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['category_id', 'author_id', 'code', 'status', 'published_at'], 'buddhism_posts_idx');
                $table->foreign('category_id', 'fk_buddhism_posts_category')->references('id')->on('buddhism_post_categories')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('author_id', 'fk_buddhism_posts_author')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buddhism_posts');
    }
};
