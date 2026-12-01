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
        if (! Schema::hasTable('temple_notification_templates')) {
            Schema::create('temple_notification_templates', function (Blueprint $table) {
                $table->id();
                $table->string('code', 100)->unique();
                $table->string('name', 255);
                $table->string('slug', 255)->nullable();
                $table->text('description')->nullable();
                $table->string('channel')->default('all');
                $table->string('subject', 500)->nullable();
                $table->longText('email_content')->nullable();
                $table->text('sms_content')->nullable();
                $table->text('push_content')->nullable();
                $table->text('in_app_content')->nullable();
                $table->json('variables')->nullable()->comment('Placeholder variables, e.g. {{title}}, {{author}}');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active'], 'temple_notification_templates_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_notification_templates');
    }
};
