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
        if (! Schema::hasTable('volunteer_assignments')) {
            Schema::create('volunteer_assignments', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('team_id');
                $table->unsignedBigInteger('event_id')->nullable()->comment('FK to temple_events.id, nullable for recurring/non-event duties');
                $table->unsignedBigInteger('buddhist_id');
                $table->string('task_description', 500);
                $table->dateTime('shift_start');
                $table->dateTime('shift_end');
                $table->string('status')->default('assigned');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['team_id', 'event_id', 'buddhist_id', 'status'], 'volunteer_assignments_idx');
                $table->foreign('team_id', 'fk_va_team')->references('id')->on('volunteer_teams')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('event_id', 'fk_va_event')->references('id')->on('temple_events')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('buddhist_id', 'fk_va_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_assignments');
    }
};
