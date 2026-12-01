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
        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('email', 255);
                $table->string('token', 255);
                $table->timestamp('expires_at')->nullable()->default(null);
                $table->timestamp('used_at')->nullable()->default(null);
                $table->timestamp('created_at')->useCurrent();
                $table->index(['email', 'token'], 'password_reset_tokens_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
