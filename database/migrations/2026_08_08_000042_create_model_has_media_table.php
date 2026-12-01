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
        if (! Schema::hasTable('model_has_media')) {
            Schema::create('model_has_media', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('media_id');
                $table->string('model_type', 100)->comment('e.g. temple_news, temple_events');
                $table->unsignedBigInteger('model_id');
                $table->string('collection_name', 100)->default('default')->comment('featured_image | thumbnail | banner | gallery | avatar');
                $table->string('name', 255)->nullable();
                $table->integer('order_column')->default(0);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['model_type', 'model_id', 'media_id', 'collection_name'], 'model_has_media_idx');
                $table->foreign('media_id', 'fk_model_has_media_media')->references('id')->on('temple_media')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_has_media');
    }
};
