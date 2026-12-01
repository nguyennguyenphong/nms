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
        if (! Schema::hasTable('comments')) {
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->string('commentable_type', 100);
                $table->unsignedBigInteger('commentable_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('parent_id')->nullable()->comment('Self-reference for threaded replies');
                $table->text('content');
                $table->boolean('is_approved')->default(false);
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable()->default(null);
                $table->boolean('is_pinned')->default(false);
                $table->boolean('is_spam')->default(false);
                $table->string('spam_reason', 500)->nullable();
                $table->unsignedInteger('like_count')->default(0);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'commentable_type', 'commentable_id', 'user_id', 'parent_id'], 'comments_idx');
                $table->foreign('user_id', 'fk_comments_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('parent_id', 'fk_comments_parent')->references('id')->on('comments')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('approved_by', 'fk_comments_approved_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
