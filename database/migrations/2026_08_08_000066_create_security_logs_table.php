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
        if (! Schema::hasTable('security_logs')) {
            Schema::create('security_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('event_type', 100)->comment('login, login_failed, password_change, permission_change, 2fa_enabled...');
                $table->text('description')->nullable();
                $table->string('location', 255)->nullable()->comment('Approximate geo-location resolved from IP');
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('device')->default('other');
                $table->string('status')->default('success');
                $table->string('severity')->default('medium');
                $table->timestamp('created_at')->useCurrent();
                $table->index(['user_id', 'event_type', 'severity', 'created_at'], 'security_logs_idx');
                $table->foreign('user_id', 'fk_security_logs_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_logs');
    }
};
