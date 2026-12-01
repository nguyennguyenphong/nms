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
        if (! Schema::hasTable('volunteer_teams')) {
            Schema::create('volunteer_teams', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->string('team_name', 255)->comment('e.g. Ban Trai Soạn, Ban Tiếp Tân, Ban Âm Thanh');
                $table->text('description')->nullable();
                $table->unsignedBigInteger('leader_id')->nullable()->comment('FK to buddhists.id');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active'], 'volunteer_teams_idx');
                $table->foreign('leader_id', 'fk_volunteer_teams_leader')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_teams');
    }
};
