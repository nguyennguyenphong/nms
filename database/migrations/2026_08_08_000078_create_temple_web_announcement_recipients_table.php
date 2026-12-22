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
        if (Schema::hasTable('temple_web_announcements')) {
            Schema::table('temple_web_announcements', function (Blueprint $table): void {
                if (! Schema::hasColumn('temple_web_announcements', 'announcement_type')) {
                    $table->string('announcement_type', 50)->default('general')->after('content');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'display_channel')) {
                    $table->string('display_channel', 50)->default('all')->after('announcement_type');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'audience_type')) {
                    $table->string('audience_type', 50)->default('all')->after('display_channel');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'target_role_ids')) {
                    $table->json('target_role_ids')->nullable()->after('audience_type');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'target_user_ids')) {
                    $table->json('target_user_ids')->nullable()->after('target_role_ids');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'action_url')) {
                    $table->string('action_url', 500)->nullable()->after('target_user_ids');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'deep_link')) {
                    $table->string('deep_link', 500)->nullable()->after('action_url');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'payload')) {
                    $table->json('payload')->nullable()->after('deep_link');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'auto_dispatch')) {
                    $table->boolean('auto_dispatch')->default(true)->after('is_pinned');
                }
                if (! Schema::hasColumn('temple_web_announcements', 'dispatched_at')) {
                    $table->timestamp('dispatched_at')->nullable()->default(null)->after('auto_dispatch');
                }
            });
        }

        if (! Schema::hasTable('temple_web_announcement_recipients')) {
            Schema::create('temple_web_announcement_recipients', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('announcement_id')
                    ->constrained('temple_web_announcements')
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->string('delivery_channel', 30)->default('inbox');
                $table->timestamp('delivered_at')->useCurrent();
                $table->timestamp('read_at')->nullable()->default(null);
                $table->timestamp('dismissed_at')->nullable()->default(null);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

                $table->unique(['announcement_id', 'user_id'], 'announcement_recipient_unique');
                $table->index(['user_id', 'read_at', 'dismissed_at'], 'announcement_recipient_inbox_idx');
                $table->index(['user_id', 'delivered_at'], 'announcement_recipient_recent_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_web_announcement_recipients');
    }
};
