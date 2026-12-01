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
        if (! Schema::hasTable('likes')) {
            Schema::create('likes', function (Blueprint $table) {
                $table->id();
                $table->string('likeable_type', 100);
                $table->unsignedBigInteger('likeable_id');
                $table->unsignedBigInteger('user_id');
                $table->string('reaction_type', 30)->default('like')->comment('like, love, pray, etc. Extensible.');
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['likeable_type', 'likeable_id', 'user_id'], 'likes_uq');
                $table->index(['user_id'], 'likes_idx');
                $table->foreign('user_id', 'fk_likes_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
