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
        if (! Schema::hasTable('user_sessions')) {
            Schema::create('user_sessions', function (Blueprint $table) {
                $table->string('id', 255);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity');
                $table->string('device')->default('other');
                $table->boolean('is_suspicious')->default(false);
                $table->string('suspicious_reason', 255)->nullable();
                $table->timestamp('expires_at')->nullable()->default(null);
                $table->timestamp('revoked_at')->nullable()->default(null);
                $table->timestamp('created_at')->useCurrent();
                $table->primary(['id']);
                $table->index(['user_id', 'last_activity'], 'user_sessions_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sessions');
    }
};
