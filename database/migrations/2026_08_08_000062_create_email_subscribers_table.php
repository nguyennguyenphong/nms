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
        if (! Schema::hasTable('email_subscribers')) {
            Schema::create('email_subscribers', function (Blueprint $table) {
                $table->id();
                $table->string('email', 255)->unique();
                $table->string('name', 255)->nullable();
                $table->string('phone', 20)->nullable();
                $table->unsignedBigInteger('buddhist_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('subscription_type')->default('all');
                $table->json('subscribed_types')->nullable();
                $table->string('frequency')->default('weekly');
                $table->string('status')->default('active');
                $table->string('locale', 10)->default('vi');
                $table->string('verification_token', 255)->nullable();
                $table->string('unsubscribe_token', 64)->nullable()->unique();
                $table->timestamp('verified_at')->nullable()->default(null);
                $table->timestamp('last_sent_at')->nullable()->default(null);
                $table->timestamp('subscribed_at')->useCurrent();
                $table->timestamp('unsubscribed_at')->nullable()->default(null);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['email', 'user_id', 'buddhist_id', 'status'], 'email_subscribers_idx');
                $table->foreign('buddhist_id', 'fk_email_subscribers_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('user_id', 'fk_email_subscribers_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_subscribers');
    }
};
