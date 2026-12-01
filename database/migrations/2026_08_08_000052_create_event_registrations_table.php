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
        if (! Schema::hasTable('event_registrations')) {
            Schema::create('event_registrations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External registration/ticket code');
                $table->string('slug', 255)->nullable();
                $table->string('registrable_type', 50)->comment('temple_events | retreats');
                $table->unsignedBigInteger('registrable_id');
                $table->unsignedBigInteger('buddhist_id')->nullable();
                $table->string('full_name', 255)->comment('Snapshot, allows registering guests without an account');
                $table->string('phone', 20);
                $table->string('email', 255)->nullable();
                $table->unsignedInteger('number_of_guests')->default(0)->comment('Additional accompanying guests beyond the registrant');
                $table->text('special_request')->nullable()->comment('Dietary needs, accessibility needs, etc.');
                $table->string('status')->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable()->default(null);
                $table->timestamp('checked_in_at')->nullable()->default(null);
                $table->boolean('payment_required')->default(false);
                $table->unsignedBigInteger('donation_id')->nullable()->comment('Link to donations table if a registration fee was paid as an offering');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['registrable_type', 'registrable_id', 'status', 'buddhist_id'], 'event_registrations_idx');
                $table->foreign('buddhist_id', 'fk_event_registrations_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('approved_by', 'fk_event_registrations_approved_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('donation_id', 'fk_event_registrations_donation')->references('id')->on('donations')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
