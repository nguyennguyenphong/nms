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
        if (! Schema::hasTable('media_folders')) {
            Schema::create('media_folders', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('parent_id')->nullable()->comment('Self-reference to build a folder tree');
                $table->string('name', 255);
                $table->string('path', 1000)->default('/')->comment('Cached full path, e.g. /gallery/events/');
                $table->text('description')->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['parent_id', 'slug'], 'media_folders_idx');
                $table->foreign('parent_id', 'fk_media_folders_parent')->references('id')->on('media_folders')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_folders');
    }
};
