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
        if (! Schema::hasTable('temple_media')) {
            Schema::create('temple_media', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('UUID, used to build unguessable public URLs');
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('folder_id')->nullable();
                $table->string('disk', 50)->default('s3')->comment('local | s3 | r2 | minio');
                $table->string('path', 1000)->comment('Storage path on the disk (not a public domain)');
                $table->string('url', 1000)->comment('Full public URL');
                $table->string('thumbnail_url', 1000)->nullable();
                $table->string('file_name', 255)->comment('Slugged server-side file name');
                $table->string('original_name', 255)->comment('Original name as uploaded by the user');
                $table->string('mime_type', 100);
                $table->string('extension', 20);
                $table->unsignedBigInteger('size')->comment('Size in bytes');
                $table->unsignedInteger('width')->nullable()->comment('Pixels, NULL if not image/video');
                $table->unsignedInteger('height')->nullable();
                $table->unsignedInteger('duration')->nullable()->comment('Seconds, for audio/video');
                $table->string('alt_text', 500)->nullable();
                $table->string('title', 255)->nullable();
                $table->text('caption')->nullable();
                $table->json('conversions')->nullable()->comment('{"thumb":"...","medium":"...","large":"..."}');
                $table->boolean('is_public')->default(true);
                $table->boolean('is_optimized')->default(false);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['folder_id', 'code'], 'temple_media_idx');
                $table->foreign('folder_id', 'fk_temple_media_folder')->references('id')->on('media_folders')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_media');
    }
};
