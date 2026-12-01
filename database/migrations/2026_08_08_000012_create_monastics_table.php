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
        if (! Schema::hasTable('monastics')) {
            Schema::create('monastics', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedInteger('version')->default(1);
                $table->string('dharma_name', 100);
                $table->string('full_name', 255)->nullable()->comment('Secular name, optional for privacy');
                $table->string('han_nom_name', 150)->nullable();
                $table->string('lineage_sect', 150)->nullable()->comment('Tông phong / Tông phái');
                $table->string('teacher_name', 255)->nullable()->comment('Bổn sư / Thầy truyền thừa');
                $table->string('gender')->comment('Tăng (male) or Ni (female)');
                $table->string('role_at_temple', 150)->nullable()->comment('e.g. Trụ trì, Tri sự, Giáo thọ');
                $table->string('rank_title', 150)->nullable()->comment('e.g. Thượng tọa, Ni sư, Đại đức, Sa di');
                $table->string('avatar', 255)->nullable();
                $table->integer('display_order')->default(1);
                $table->unsignedBigInteger('user_id')->nullable()->unique();
                $table->boolean('is_current')->default(true)->comment('false = transferred/relocated to another temple');
                $table->boolean('is_published')->default(true);
                $table->boolean('is_deceased')->default(true)->comment('false = alive / true = deceased');
                $table->integer('date_of_death')->nullable();
                $table->date('ordination_date')->nullable()->comment('Ngày xuất gia');
                $table->date('precept_date')->nullable()->comment('Ngày thọ giới cụ túc');
                $table->string('education_level', 500)->nullable();
                $table->longText('biography')->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'is_current', 'is_published', 'is_deceased'], 'monastics_idx');
                $table->foreign('user_id', 'fk_monastics_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monastics');
    }
};
