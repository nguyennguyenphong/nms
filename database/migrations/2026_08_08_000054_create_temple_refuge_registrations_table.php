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
        if (! Schema::hasTable('temple_refuge_registrations')) {
            Schema::create('temple_refuge_registrations', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('period_id')->nullable()->index();
                $table->unsignedBigInteger('buddhist_id')->nullable()->comment('Link if registrant already has a lay account');
                $table->string('full_name', 255);
                $table->string('gender');
                $table->date('date_of_birth');
                $table->string('phone', 20);
                $table->string('email', 255)->nullable();
                $table->text('address');
                $table->string('desired_dharma_name', 100)->nullable();
                $table->string('assigned_dharma_name', 100)->nullable();
                $table->string('refuge_master', 255)->nullable();
                $table->string('certificate_number', 50)->nullable();
                $table->date('ceremony_date')->comment('Scheduled refuge ritual date');
                $table->string('status')->default('pending');
                $table->text('note')->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['phone', 'ceremony_date', 'status'], 'temple_refuge_registrations_idx');
                $table->foreign('buddhist_id', 'fk_refuge_registrations_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_refuge_registrations');
    }
};
