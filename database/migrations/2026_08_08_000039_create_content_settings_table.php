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
        if (! Schema::hasTable('content_settings')) {
            Schema::create('content_settings', function (Blueprint $table) {
                $table->id();
                $table->string('content_type', 50)->comment('Table name, e.g. retreats, temple_news');
                $table->unsignedBigInteger('content_id');
                $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'cancelled'])->default('draft');
                $table->integer('sort_order')->default(1);
                $table->boolean('is_public')->default(false);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_breaking')->default(false);
                $table->boolean('is_repeated')->default(false);
                $table->boolean('allow_comment')->default(true);
                $table->boolean('allow_share')->default(true);
                $table->boolean('allow_download')->default(false);
                $table->boolean('allow_print')->default(false);
                $table->enum('notification_method', ['none', 'email', 'sms', 'push'])->default('none');
                $table->string('meta_title', 255)->nullable();
                $table->string('slug', 255);
                $table->string('meta_description', 500)->nullable();
                $table->string('meta_keywords', 255)->nullable();
                $table->string('og_image', 255)->nullable();
                $table->string('canonical_url', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['content_type', 'content_id'], 'content_settings_uq');
                $table->index(['content_id', 'slug'], 'content_settings_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_settings');
    }
};
