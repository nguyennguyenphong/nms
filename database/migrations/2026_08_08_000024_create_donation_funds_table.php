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
        if (! Schema::hasTable('donation_funds')) {
            Schema::create('donation_funds', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('e.g. FUND-TAMBAO, FUND-XAYDUNG, FUND-PHONGSANH');
                $table->string('slug', 255)->nullable();
                $table->string('fund_name', 255)->comment('e.g. Tam Bảo, Xây dựng, Phóng sanh, Từ thiện, Trai Tăng');
                $table->text('description')->nullable();
                $table->decimal('goal_amount', 18, 2)->nullable()->comment('Optional fundraising target');
                $table->decimal('raised_amount', 18, 2)->default(0)->comment('Denormalized running total, kept in sync by application/trigger');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable()->comment('NULL = open-ended, ongoing fund (e.g. general Tam Bảo fund)');
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active'], 'donation_funds_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_funds');
    }
};
