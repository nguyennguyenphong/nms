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
                $table->string('code', 50)->unique();
                $table->string('title', 500);
                $table->string('slug', 500)->unique();
                $table->text('summary')->nullable();
                $table->longText('content');
                $table->string('priority')->default('normal');
                $table->boolean('is_pinned')->default(false)->comment('Pin to top of website noticeboard');
                $table->unsignedInteger('view_count')->default(0);
                $table->string('status')->default('draft');
                $table->timestamp('publish_start')->nullable()->default(null)->comment('Start showing on site');
                $table->timestamp('publish_end')->nullable()->default(null)->comment('Stop showing on site (NULL = forever)');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'status', 'is_pinned', 'publish_start'], 'temple_web_announcements_idx');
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
