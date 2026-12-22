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
        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();

                // Actor & Impersonation Context
                $table->unsignedBigInteger('user_id')->nullable()->comment('NULL for system/automated actions');
                $table->string('username_snapshot', 100)->nullable();
                $table->string('role_code_snapshot', 50)->nullable();
                $table->unsignedBigInteger('impersonated_by')->nullable();

                // Event Scope & Target Information
                $table->string('module', 50)->default('SYSTEM');
                $table->string('subsystem', 50)->nullable();
                $table->string('action', 100)->comment('create, read, update, delete, approve...');
                $table->string('severity', 20)->default('INFO');
                $table->string('model_type', 100)->nullable()->comment('e.g. temple_news, temple_events, users');
                $table->string('model_name', 500)->nullable()->comment('Cached display name of the record');
                $table->string('table_name', 150)->nullable();
                $table->unsignedBigInteger('record_id')->default(0);
                $table->string('target_summary', 255)->nullable();
                $table->text('description')->nullable();

                // Detailed Data Changes & Differences
                $table->json('old_values')->nullable()->comment('Values before update');
                $table->json('new_values')->nullable()->comment('Values after update');
                $table->json('diff_data')->nullable();
                $table->json('changed_fields')->nullable();

                // Request & Network Context
                $table->string('ip_address', 45)->nullable();
                $table->string('ip_country', 100)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('client_type', 30)->default('WEB');
                $table->string('session_id', 128)->nullable();
                $table->string('device_id', 128)->nullable();

                // Distributed Tracing & API Execution
                $table->string('request_id', 64)->nullable();
                $table->string('trace_id', 128)->nullable();
                $table->string('span_id', 64)->nullable();
                $table->string('method', 10)->nullable();
                $table->string('url', 500)->nullable();
                $table->json('query_params')->nullable();
                $table->integer('status_code')->nullable();
                $table->integer('duration_ms')->nullable();

                // Error & Security Details
                $table->string('status')->default('success');
                $table->boolean('is_security_event')->default(false);
                $table->text('error_message')->nullable();
                $table->text('stack_trace')->nullable();

                // Reason & Approval Note
                $table->text('reason')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();

                // Extensibility & Creation Timestamp
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['user_id', 'model_type', 'record_id'], 'activity_logs_idx');
                $table->index(['module', 'severity', 'created_at'], 'activity_logs_module_severity_idx');
                $table->index(['request_id'], 'activity_logs_request_id_idx');
                $table->index(['trace_id'], 'activity_logs_trace_id_idx');
                $table->index(['created_at'], 'activity_logs_created_at_idx');
                $table->index(['action', 'status', 'created_at'], 'activity_logs_action_status_idx');
                $table->index(['table_name', 'record_id'], 'activity_logs_table_record_idx');

                $table->foreign('user_id', 'fk_activity_logs_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('impersonated_by', 'fk_activity_logs_impersonated_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('approved_by', 'fk_activity_logs_approved_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
