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
        if (! Schema::hasTable('retreats')) {
            Schema::create('retreats', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('retreat_category_id');
                $table->string('retreat_name', 255);
                $table->string('slug', 255)->unique();
                $table->text('description')->nullable();
                $table->longText('content');
                $table->dateTime('start_time');
                $table->dateTime('end_time');
                $table->unsignedInteger('max_participants')->nullable()->comment('NULL = unlimited. Bug fix: original column name had a trailing space');
                $table->unsignedInteger('current_participants')->default(0);
                $table->decimal('fee_amount', 18, 2)->default(0)->comment('0 = free retreat');
                $table->string('status', 50)->default('draft');
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->string('avatar', 255)->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'slug', 'retreat_category_id', 'status'], 'retreats_idx');
                $table->foreign('retreat_category_id', 'fk_retreats_category')->references('id')->on('retreat_categories')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retreats');
    }
};
