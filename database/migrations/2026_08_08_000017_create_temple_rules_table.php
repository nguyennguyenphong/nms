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
        if (! Schema::hasTable('temple_rules')) {
            Schema::create('temple_rules', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('motto', 255);
                $table->text('description')->nullable();
                $table->text('preamble');
                $table->longText('general_regulations');
                $table->longText('retreatant_rules')->nullable();
                $table->longText('schedule_content')->comment('Daily/weekly practice schedule (thời khóa biểu)');
                $table->longText('prohibited_items')->nullable();
                $table->string('note', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(0);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['is_active', 'code'], 'temple_rules_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_rules');
    }
};
