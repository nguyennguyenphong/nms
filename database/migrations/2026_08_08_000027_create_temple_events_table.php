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
        if (! Schema::hasTable('temple_events')) {
            Schema::create('temple_events', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->unsignedBigInteger('event_category_id');
                $table->string('title', 500);
                $table->string('slug', 255)->unique();
                $table->text('description');
                $table->longText('content');
                $table->string('event_type', 50)->default('other');
                $table->string('location', 255);
                $table->decimal('map_latitude', 18, 2)->nullable();
                $table->decimal('map_longitude', 18, 2)->nullable();
                $table->dateTime('start_date');
                $table->dateTime('end_date');
                $table->boolean('requires_approval')->default(false)->comment('Whether registration requires manual approval');
                $table->boolean('requires_registration')->default(false);
                $table->unsignedInteger('max_participants')->nullable()->comment('NULL = unlimited');
                $table->unsignedInteger('current_participants')->default(0)->comment('Denormalized cache, kept in sync by application/trigger');
                $table->string('status', 50)->default('draft');
                $table->unsignedInteger('version')->default(1);
                $table->string('contact_person', 255)->nullable();
                $table->string('contact_phone', 20)->nullable();
                $table->string('contact_email', 255)->nullable();
                $table->unsignedInteger('view_count')->default(0);
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'event_category_id', 'slug', 'status', 'start_date'], 'temple_events_idx');
                $table->foreign('event_category_id', 'fk_temple_events_category')->references('id')->on('temple_event_categories')->onUpdate('cascade')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_events');
    }
};
