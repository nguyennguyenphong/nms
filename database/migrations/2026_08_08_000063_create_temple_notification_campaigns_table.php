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
        if (! Schema::hasTable('temple_notification_campaigns')) {
            Schema::create('temple_notification_campaigns', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('notification_category_id');
                $table->string('slug', 255)->nullable();
                $table->string('title', 500);
                $table->text('description')->nullable();
                $table->unsignedBigInteger('template_id');
                $table->string('channel')->default('email');
                $table->string('target_type')->default('all_subscribers');
                $table->json('segment_filter')->nullable();
                $table->unsignedInteger('recipient_count')->default(0);
                $table->unsignedInteger('sent_count')->default(0);
                $table->unsignedInteger('delivered_count')->default(0);
                $table->unsignedInteger('failed_count')->default(0);
                $table->unsignedInteger('opened_count')->default(0);
                $table->unsignedInteger('clicked_count')->default(0);
                $table->string('schedule_type')->default('immediate');
                $table->timestamp('scheduled_at')->nullable()->default(null);
                $table->string('recurrence_pattern', 100)->nullable();
                $table->string('status')->default('draft');
                $table->unsignedInteger('version')->default(1);
                $table->timestamp('sent_at')->nullable()->default(null);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'notification_category_id', 'template_id', 'status'], 'temple_notification_campaigns_idx');
                $table->foreign('notification_category_id', 'fk_tnc_category')->references('id')->on('temple_notification_categories')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('template_id', 'fk_tnc_template')->references('id')->on('temple_notification_templates')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_notification_campaigns');
    }
};
