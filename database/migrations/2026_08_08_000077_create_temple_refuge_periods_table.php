<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('temple_refuge_periods')) {
            Schema::create('temple_refuge_periods', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->unique();
                $table->string('title', 255);
                $table->date('ceremony_date');
                $table->timestamp('registration_start_at')->nullable();
                $table->timestamp('registration_end_at')->nullable();
                $table->unsignedInteger('max_participants')->nullable();
                $table->string('refuge_master', 255)->nullable();
                $table->string('location', 255)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_open')->default(false);
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['is_active', 'is_open', 'ceremony_date'], 'temple_refuge_periods_open_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('temple_refuge_periods');
    }
};
