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
        if (! Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('tokenable_type', 100)->comment('Polymorphic owner type, usually users');
                $table->unsignedBigInteger('tokenable_id');
                $table->string('name', 255);
                $table->string('token_hash', 255)->unique()->comment('SHA-256 hash of the raw token, never store plaintext');
                $table->json('abilities')->nullable()->comment('Scoped abilities, e.g. ["news:read","events:read"]');
                $table->timestamp('last_used_at')->nullable()->default(null);
                $table->timestamp('expires_at')->nullable()->default(null);
                $table->timestamp('revoked_at')->nullable()->default(null);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->index(['tokenable_type', 'tokenable_id'], 'pat_idx_owner');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
