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
        if (! Schema::hasTable('content_revisions')) {
            Schema::create('content_revisions', function (Blueprint $table) {
                $table->id();
                $table->string('revisionable_type', 100);
                $table->unsignedBigInteger('revisionable_id');
                $table->unsignedInteger('version_number');
                $table->json('snapshot')->comment('Full serialized snapshot of the record at this version');
                $table->string('change_summary', 500)->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unique(['revisionable_type', 'revisionable_id', 'version_number'], 'content_revisions_uq');
                $table->index(['revisionable_type', 'revisionable_id'], 'content_revisions_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_revisions');
    }
};
