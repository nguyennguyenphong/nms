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
        if (! Schema::hasTable('buddhists')) {
            Schema::create('buddhists', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('External member code, printed on membership card');
                $table->unsignedBigInteger('user_id')->nullable()->unique()->comment('Nullable: a buddhist record may exist before a login account is created');
                $table->string('dharma_name', 100)->nullable()->comment('Pháp danh');
                $table->string('full_name', 255);
                $table->date('date_of_birth')->nullable();
                $table->string('gender')->nullable();
                $table->text('address')->nullable();
                $table->string('city', 100)->nullable();
                $table->string('ward', 100)->nullable();
                $table->date('refuge_date')->nullable()->comment('Ngày quy y');
                $table->string('refuge_master', 255)->nullable()->comment('Bổn sư truyền quy y');
                $table->string('refuge_certificate_number', 50)->nullable();
                $table->string('occupation', 255)->nullable();
                $table->string('education_level', 100)->nullable();
                $table->text('volunteer_skills')->nullable();
                $table->boolean('member_status')->default(true);
                $table->string('url_qualification', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['user_id', 'code', 'member_status'], 'buddhists_idx');
                $table->foreign('user_id', 'fk_buddhists_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buddhists');
    }
};
