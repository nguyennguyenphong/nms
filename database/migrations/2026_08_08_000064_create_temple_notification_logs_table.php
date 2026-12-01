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
        if (! Schema::hasTable('temple_notification_logs')) {
            Schema::create('temple_notification_logs', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('campaign_id');
                $table->unsignedBigInteger('subscriber_id');
                $table->string('recipient_email', 255)->nullable();
                $table->string('recipient_phone', 20)->nullable();
                $table->string('channel');
                $table->string('subject', 500)->nullable();
                $table->text('content')->nullable();
                $table->string('status')->default('pending');
                $table->text('error_message')->nullable();
                $table->string('provider', 100)->nullable();
                $table->string('provider_message_id', 255)->nullable();
                $table->timestamp('sent_at')->nullable()->default(null);
                $table->timestamp('delivered_at')->nullable()->default(null);
                $table->timestamp('opened_at')->nullable()->default(null);
                $table->timestamp('clicked_at')->nullable()->default(null);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->index(['campaign_id', 'subscriber_id', 'status'], 'temple_notification_logs_idx');
                $table->foreign('campaign_id', 'fk_tnl_campaign')->references('id')->on('temple_notification_campaigns')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('subscriber_id', 'fk_tnl_subscriber')->references('id')->on('email_subscribers')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_notification_logs');
    }
};
