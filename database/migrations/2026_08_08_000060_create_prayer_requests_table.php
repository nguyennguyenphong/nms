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
        if (! Schema::hasTable('prayer_requests')) {
            Schema::create('prayer_requests', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('requester_buddhist_id')->nullable();
                $table->string('requester_name', 255);
                $table->string('requester_phone', 20)->nullable();
                $table->string('requester_email', 255)->nullable();
                $table->string('request_type')->default('general')->comment('Cầu an / Cầu siêu / Cầu bình an sức khỏe / khác');
                $table->text('content')->comment('Free-text prayer request/intention');
                $table->boolean('is_public')->default(false)->comment('Whether it may be displayed publicly (anonymized) on the site');
                $table->string('status')->default('pending');
                $table->date('scheduled_date')->nullable()->comment('Date the ceremony/chanting session is scheduled');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['requester_buddhist_id', 'request_type', 'status'], 'prayer_requests_idx');
                $table->foreign('requester_buddhist_id', 'fk_prayer_requests_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};
