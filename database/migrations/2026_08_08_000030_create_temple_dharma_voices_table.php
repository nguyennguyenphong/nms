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
        if (! Schema::hasTable('temple_dharma_voices')) {
            Schema::create('temple_dharma_voices', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('category_id');
                $table->unsignedBigInteger('monastic_id')->nullable()->comment('Giảng sư (Monastic speaker)');
                $table->string('monastic_name', 255)->nullable()->comment('Tên giảng sư khi chưa có tài khoản hoặc giảng sư khách');
                $table->string('title', 500);
                $table->string('slug', 255)->nullable();
                $table->text('description')->nullable();
                $table->longText('content')->nullable();
                $table->string('type', 50)->default('video');
                $table->string('media_url', 500)->nullable()->comment('YouTube embed URL or Audio MP3 link');
                $table->unsignedInteger('duration')->nullable()->comment('Duration in seconds');
                $table->unsignedInteger('view_count')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->string('status', 50)->default('published');
                $table->string('thumbnail', 255)->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['category_id', 'monastic_id', 'slug', 'code'], 'temple_dharma_voices_idx');
                $table->foreign('category_id', 'fk_dharma_voices_category')->references('id')->on('temple_dharma_voice_categories')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('monastic_id', 'fk_dharma_voices_monastic')->references('id')->on('monastics')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_dharma_voices');
    }
};
