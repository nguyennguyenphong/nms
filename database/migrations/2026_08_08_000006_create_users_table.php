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
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External code / public user id');
                $table->string('username', 255)->unique();
                $table->string('email', 255)->unique();
                $table->string('password', 255);
                $table->string('phone', 20)->nullable();
                $table->boolean('is_active')->default(true);
                $table->string('user_avatar', 255)->nullable();
                $table->timestamp('last_login_at')->nullable()->default(null);
                $table->string('last_login_ip', 45)->nullable()->comment('VARCHAR(45) to fit IPv6');
                $table->integer('login_attempts')->default(0);
                $table->timestamp('locked_until')->nullable()->default(null);
                $table->timestamp('email_verified_at')->nullable()->default(null);
                $table->timestamp('phone_verified_at')->nullable()->default(null);
                $table->boolean('two_factor_enabled')->default(false);
                $table->string('two_factor_secret', 255)->nullable();
                $table->string('remember_token', 255)->nullable();
                $table->string('image_qr', 255)->nullable()->comment('Personal QR code image (e.g. for temple check-in / donation lookup)');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'email', 'phone', 'is_active'], 'users_idx_lookup');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
