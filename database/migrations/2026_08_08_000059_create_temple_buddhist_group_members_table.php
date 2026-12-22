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
        if (! Schema::hasTable('temple_buddhist_group_members')) {
            Schema::create('temple_buddhist_group_members', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('group_id')->comment('FK to temple_buddhist_groups');
                $table->unsignedBigInteger('buddhist_id')->comment('FK to buddhists');
                $table->string('role')->default('member');
                $table->date('joined_at');
                $table->boolean('is_active')->default(true);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unique(['group_id', 'buddhist_id'], 'temple_buddhist_group_members_uq');
                $table->index(['group_id', 'buddhist_id', 'is_active'], 'temple_buddhist_group_members_idx');
                $table->foreign('group_id', 'fk_bgm_group')->references('id')->on('temple_buddhist_groups')->onUpdate('cascade')->onDelete('cascade');
                $table->foreign('buddhist_id', 'fk_bgm_buddhist')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_buddhist_group_members');
    }
};
