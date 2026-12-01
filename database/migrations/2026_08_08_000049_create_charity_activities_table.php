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
        if (! Schema::hasTable('charity_activities')) {
            Schema::create('charity_activities', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable()->unique();
                $table->unsignedBigInteger('fund_id')->nullable()->comment('Optional link to donation_funds');
                $table->string('type', 50)->default('difficult_circumstances')->comment('Activity topic / theme');
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->longText('content');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->decimal('target_amount', 18, 2)->nullable();
                $table->decimal('raised_amount', 18, 2)->default(0);
                $table->string('address', 255)->nullable();
                $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'status', 'fund_id', 'type'], 'charity_activities_idx');
                $table->foreign('fund_id', 'fk_charity_activities_fund')->references('id')->on('donation_funds')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charity_activities');
    }
};
