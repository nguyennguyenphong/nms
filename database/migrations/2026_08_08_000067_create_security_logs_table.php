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

                // Actor & Impersonation Context
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('target_account', 255)->nullable();
                $table->string('username_snapshot', 100)->nullable();
                $table->string('role_code_snapshot', 50)->nullable();
                $table->unsignedBigInteger('impersonated_by')->nullable();

                // Event Scope & Target Information
                $table->string('module', 50)->default('AUTH');
                $table->string('subsystem', 50)->nullable();
                $table->string('event_type', 100)->comment('login, login_failed, password_change, permission_change, 2fa_enabled...');
                $table->string('action', 50)->nullable();
                $table->string('table_name', 150)->nullable();
                $table->unsignedBigInteger('record_id')->nullable();
                $table->string('target_summary', 255)->nullable();
                $table->text('description')->nullable();

                // Detailed Data Changes & Differences
                $table->json('old_data')->nullable();
                $table->json('new_data')->nullable();
                $table->json('diff_data')->nullable();
                $table->json('changed_fields')->nullable();

                // Request & Network Context
                $table->string('location', 255)->nullable()->comment('Approximate geo-location resolved from IP');
                $table->string('ip_address', 45)->nullable();
                $table->string('ip_country', 100)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('client_type', 30)->default('WEB');
                $table->string('session_id', 128)->nullable();
                $table->string('device_id', 128)->nullable();
                $table->string('device')->default('other');

                // Distributed Tracing & API Execution
                $table->string('request_id', 64)->nullable();
                $table->string('trace_id', 128)->nullable();
                $table->string('span_id', 64)->nullable();
                $table->string('method', 10)->nullable();
                $table->string('url', 500)->nullable();
                $table->json('query_params')->nullable();
                $table->integer('status_code')->nullable();
                $table->integer('duration_ms')->nullable();

                // Status, Severity & Security Details
                $table->string('status')->default('success');
                $table->string('severity', 20)->default('INFO');
                $table->boolean('is_security_event')->default(true);
                $table->text('error_message')->nullable();
                $table->text('stack_trace')->nullable();

                // Reason & Approval Note
                $table->text('reason')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();

                // Extensibility & Creation Timestamp
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['user_id', 'event_type', 'severity', 'created_at'], 'security_logs_idx');
                $table->index(['module', 'severity', 'created_at'], 'security_logs_module_severity_idx');
                $table->index(['created_at'], 'security_logs_created_at_idx');
                $table->index(['event_type', 'status', 'created_at'], 'security_logs_event_status_idx');
                $table->index(['target_account'], 'security_logs_target_account_idx');
                $table->index(['request_id'], 'security_logs_request_id_idx');
                $table->index(['trace_id'], 'security_logs_trace_id_idx');

                $table->foreign('user_id', 'fk_security_logs_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('impersonated_by', 'fk_security_logs_impersonated_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('approved_by', 'fk_security_logs_approved_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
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
