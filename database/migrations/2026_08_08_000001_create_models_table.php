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
        if (! Schema::hasTable('models')) {
            Schema::create('models', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External code, e.g. MDL-NEWS');
                $table->string('model_name', 255)->comment('Fully qualified class/table reference, e.g. App\\Models\\TempleNews');
                $table->string('table_name', 100)->comment('Actual physical table name, e.g. temple_news');
                $table->string('display_name', 100)->comment('Human readable label, e.g. News Article');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_active', 'table_name'], 'models_idx_lookup');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('models');
    }
};
