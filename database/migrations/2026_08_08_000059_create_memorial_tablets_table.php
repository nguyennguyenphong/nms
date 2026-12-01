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
        if (! Schema::hasTable('memorial_tablets')) {
            Schema::create('memorial_tablets', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('slug', 255)->nullable();
                $table->string('tablet_type')->comment('long_life = Bài vị cầu an (living); memorial = Bài vị cầu siêu (deceased)');
                $table->unsignedBigInteger('registrant_buddhist_id')->nullable()->comment('The member who registered/sponsors this tablet');
                $table->string('subject_name', 255)->comment('Name on the tablet (self, family member, or the deceased)');
                $table->string('dharma_name', 100)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->date('date_of_death')->nullable()->comment('Applicable for memorial tablets only');
                $table->string('relationship', 100)->nullable()->comment('Relationship of the registrant to the subject, e.g. Con trai, Bản thân');
                $table->string('location_in_hall', 100)->nullable()->comment('Physical position identifier in the memorial hall');
                $table->date('start_date');
                $table->date('end_date')->nullable()->comment('NULL = indefinite/until renewed');
                $table->unsignedBigInteger('fee_donation_id')->nullable()->comment('Optional link to the donations table if a fee was offered');
                $table->string('status')->default('active');
                $table->text('note')->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['registrant_buddhist_id', 'tablet_type', 'status'], 'memorial_tablets_idx');
                $table->foreign('registrant_buddhist_id', 'fk_memorial_tablets_registrant')->references('id')->on('buddhists')->onUpdate('cascade')->onDelete('set null');
                $table->foreign('fee_donation_id', 'fk_memorial_tablets_donation')->references('id')->on('donations')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memorial_tablets');
    }
};
