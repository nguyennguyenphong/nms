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
        if (! Schema::hasTable('temple_history_timelines')) {
            Schema::create('temple_history_timelines', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->integer('history_year');
                $table->string('history_timeline_name', 255);
                $table->text('description');
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['history_year'], 'temple_history_timelines_uq_year');
                $table->index(['code'], 'temple_history_timelines_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_history_timelines');
    }
};
