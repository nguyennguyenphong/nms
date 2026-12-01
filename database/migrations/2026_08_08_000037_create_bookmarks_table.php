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
        if (! Schema::hasTable('bookmarks')) {
            Schema::create('bookmarks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('bookmarkable_type', 100);
                $table->unsignedBigInteger('bookmarkable_id');
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['user_id', 'bookmarkable_type', 'bookmarkable_id'], 'bookmarks_uq');
                $table->index(['bookmarkable_type', 'bookmarkable_id'], 'bookmarks_idx');
                $table->foreign('user_id', 'fk_bookmarks_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
