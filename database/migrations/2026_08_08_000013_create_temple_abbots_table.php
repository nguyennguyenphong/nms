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
        if (! Schema::hasTable('temple_abbots')) {
            Schema::create('temple_abbots', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('dharma_name', 100);
                $table->string('han_nom_name', 150)->nullable();
                $table->string('slug', 255)->nullable();
                $table->string('full_name', 255);
                $table->integer('date_of_birth')->nullable();
                $table->integer('date_of_death')->nullable();
                $table->integer('ordination_year')->nullable();
                $table->string('tenure', 150)->comment('e.g. "1990 - 2010"');
                $table->integer('tenure_start_year')->nullable();
                $table->integer('tenure_end_year')->nullable();
                $table->boolean('is_current')->default(false)->comment('true = current abbot');
                $table->string('education', 500)->nullable();
                $table->string('lineage_sect', 150)->nullable()->comment('Tông phong / Tông phái');
                $table->string('teacher_name', 255)->nullable()->comment('Bổn sư / Thầy truyền thừa');
                $table->unsignedBigInteger('monastic_id')->nullable()->comment('FK to monastics table if linked');
                $table->string('home_town', 255)->nullable();
                $table->text('achievements')->nullable();
                $table->boolean('is_published')->default(true);
                $table->boolean('status')->default(true);
                $table->longText('note')->nullable();
                $table->string('avatar', 255)->nullable();
                $table->integer('display_order')->default(1);
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_published'], 'temple_abbots_idx');
                $table->foreign('monastic_id', 'fk_temple_abbots_monastic')->references('id')->on('monastics')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_abbots');
    }
};
