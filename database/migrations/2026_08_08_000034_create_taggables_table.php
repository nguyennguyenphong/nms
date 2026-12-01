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
        if (! Schema::hasTable('taggables')) {
            Schema::create('taggables', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tag_id');
                $table->string('taggable_type', 100)->comment('Table name of the tagged record, e.g. temple_news');
                $table->unsignedBigInteger('taggable_id');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unique(['taggable_type', 'taggable_id', 'tag_id'], 'taggables_uq');
                $table->index(['taggable_type', 'taggable_id', 'tag_id'], 'taggables_idx');
                $table->foreign('tag_id', 'fk_taggables_tag')->references('id')->on('temple_tags')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taggables');
    }
};
