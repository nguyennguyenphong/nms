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
        if (! Schema::hasTable('temple_disbursements')) {
            Schema::create('temple_disbursements', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External expenditure code');
                $table->unsignedBigInteger('fund_id')->comment('FK to donation_funds');
                $table->unsignedBigInteger('charity_activity_id')->nullable()->comment('Optional link to specific charity activity/campaign');
                $table->string('recipient_name', 255)->comment('Entity or location receiving charity/aid');
                $table->decimal('amount', 18, 2);
                $table->text('purpose')->comment('Specific detail on how the donation funds are used');
                $table->date('disbursed_at');
                $table->string('receipt_image', 255)->nullable()->comment('Transparent invoice/bill scan for public audits');
                $table->string('status')->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable()->comment('FK to users.id');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['fund_id', 'code', 'disbursed_at', 'charity_activity_id'], 'temple_disbursements_idx');
                $table->foreign('fund_id', 'fk_disbursements_fund')->references('id')->on('donation_funds')->onUpdate('cascade')->onDelete('restrict');
                $table->foreign('approved_by', 'fk_disbursements_approved_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('charity_activity_id', 'fk_disbursements_charity_activity')->references('id')->on('charity_activities')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_disbursements');
    }
};
