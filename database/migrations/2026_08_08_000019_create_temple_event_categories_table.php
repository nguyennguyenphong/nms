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
        if (! Schema::hasTable('temple_event_categories')) {
            Schema::create('temple_event_categories', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->nullable();
                $table->string('event_category_name', 255);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();

                // Indexes
                $table->unique('slug', 'tec_slug_unique');
                $table->index('is_active', 'tec_is_active_idx');
                $table->index('display_order', 'tec_display_order_idx');
                $table->index('deleted_at', 'tec_deleted_at_idx');
                $table->index('updated_at', 'tec_updated_at_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_event_categories');
    }
};
