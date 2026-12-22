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
        if (! Schema::hasTable('volunteer_team_members')) {
            Schema::create('volunteer_team_members', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('team_id');
                $table->unsignedBigInteger('buddhist_id');
                $table->date('joined_at');
                $table->date('left_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['team_id', 'buddhist_id'], 'volunteer_team_members_uq');
                $table->foreign('team_id', 'fk_vtm_team')->references('id')->on('volunteer_teams')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('buddhist_id', 'fk_vtm_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_team_members');
    }
};
