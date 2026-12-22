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
        if (! Schema::hasTable('temple_web_announcements')) {
            Schema::create('temple_web_announcements', function (Blueprint $table) {
                $table->id();
                $table->string('title', 500);
                $table->string('slug', 500)->unique();
                $table->text('summary')->nullable();
                $table->longText('content');
                $table->string('announcement_type', 50)->default('general');
                $table->string('display_channel', 50)->default('all');
                $table->string('audience_type', 50)->default('all');
                $table->json('target_role_ids')->nullable();
                $table->json('target_user_ids')->nullable();
                $table->string('action_url', 500)->nullable();
                $table->string('deep_link', 500)->nullable();
                $table->json('payload')->nullable();
                $table->string('priority', 30)->default('normal');
                $table->boolean('is_pinned')->default(false)->comment('Pin to top of website noticeboard');
                $table->boolean('auto_dispatch')->default(true)->comment('Auto-create per-user inbox deliveries on publish');
                $table->timestamp('dispatched_at')->nullable()->default(null);
                $table->unsignedInteger('view_count')->default(0);
                $table->string('status', 30)->default('draft');
                $table->timestamp('publish_start')->nullable()->default(null)->comment('Start showing on site');
                $table->timestamp('publish_end')->nullable()->default(null)->comment('Stop showing on site (NULL = forever)');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['status', 'is_pinned', 'publish_start'], 'temple_web_announcements_idx');
                $table->index(['status', 'audience_type', 'publish_start', 'publish_end'], 'temple_web_announcements_audience_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_web_announcements');
    }
};
