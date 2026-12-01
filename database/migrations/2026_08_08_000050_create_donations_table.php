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
        if (! Schema::hasTable('donations')) {
            Schema::create('donations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External receipt number shown to the donor');
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('fund_id');
                $table->unsignedBigInteger('buddhist_id')->nullable()->comment('NULL when donor is not a registered member');
                $table->string('donor_name', 255)->comment('Snapshot of donor name at time of donation (or "Anonymous")');
                $table->string('donor_phone', 20)->nullable();
                $table->string('donor_email', 255)->nullable();
                $table->boolean('is_anonymous')->default(false)->comment('Hide donor name from public donor lists');
                $table->decimal('amount', 18, 2);
                $table->char('currency', 3)->default('VND');
                $table->string('payment_method')->default('cash');
                $table->string('payment_reference', 255)->nullable()->comment('Gateway transaction id, bank transfer note, etc.');
                $table->text('dedication_note')->nullable()->comment('Hồi hướng / lời cầu nguyện kèm theo');
                $table->unsignedBigInteger('related_event_id')->nullable()->comment('Optional link if the donation is tied to a specific event');
                $table->unsignedBigInteger('charity_activity_id')->nullable()->comment('Optional link if the donation is tied to a specific charity activity');
                $table->string('status')->default('pending');
                $table->timestamp('confirmed_at')->nullable()->default(null);
                $table->unsignedBigInteger('confirmed_by')->nullable();
                $table->boolean('receipt_issued')->default(false);
                $table->string('receipt_url', 255)->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['fund_id', 'buddhist_id', 'status', 'created_at', 'charity_activity_id'], 'donations_idx');
                $table->foreign('fund_id', 'fk_donations_fund')->references('id')->on('donation_funds')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('buddhist_id', 'fk_donations_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('related_event_id', 'fk_donations_event')->references('id')->on('temple_events')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('confirmed_by', 'fk_donations_confirmed_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('charity_activity_id', 'fk_donations_charity_activity')->references('id')->on('charity_activities')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
