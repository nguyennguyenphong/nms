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
        if (! Schema::hasTable('temple_buddhist_groups')) {
            Schema::create('temple_buddhist_groups', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->string('group_name', 255)->comment('Name of the Buddhist practice group, e.g. Đạo tràng Pháp Hoa');
                $table->text('description')->nullable();
                $table->unsignedBigInteger('leader_id')->nullable()->comment('FK to buddhists.id (Lay group leader)');
                $table->unsignedBigInteger('advisor_id')->nullable()->comment('FK to monastics.id (Resident monk sponsor/instructor)');
                $table->string('meeting_schedule', 255)->nullable()->comment('Schedule of regular assemblies');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active'], 'temple_buddhist_groups_idx');
                $table->foreign('leader_id', 'fk_buddhist_groups_leader')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('advisor_id', 'fk_buddhist_groups_advisor')->references('id')->on('monastics')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_buddhist_groups');
    }
};
