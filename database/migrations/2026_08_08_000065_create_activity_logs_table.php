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
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('user_id')->nullable()->comment('NULL for system/automated actions');
                $table->string('action', 100)->comment('create, read, update, delete, approve...');
                $table->string('model_type', 100)->comment('e.g. temple_news, temple_events, users');
                $table->string('model_name', 500)->nullable()->comment('Cached display name of the record');
                $table->unsignedBigInteger('record_id');
                $table->text('description')->nullable();
                $table->json('old_values')->nullable()->comment('Values before update');
                $table->json('new_values')->nullable()->comment('Values after update');
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('status')->default('success');
                $table->text('error_message')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['user_id', 'model_type', 'record_id', 'created_at'], 'activity_logs_idx');
                $table->foreign('user_id', 'fk_activity_logs_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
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
