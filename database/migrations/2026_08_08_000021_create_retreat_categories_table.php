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
        if (! Schema::hasTable('retreat_categories')) {
            Schema::create('retreat_categories', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->nullable();
                $table->string('retreat_category_name', 255);
                $table->text('description')->nullable();
                $table->integer('display_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['is_active'], 'retreat_categories_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retreat_categories');
    }
};
