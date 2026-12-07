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
                $table->unsignedBigInteger('event_category_id');
                $table->string('title', 500);
                $table->string('slug', 255)->unique();
                $table->text('description');
                $table->longText('content');
                $table->string('event_type', 50)->default('other');
                $table->string('location', 255);
                $table->decimal('map_latitude', 18, 15)->nullable()->change();
                $table->decimal('map_longitude', 18, 15)->nullable()->change();
                $table->dateTime('start_date');
                $table->dateTime('end_date');
                $table->boolean('requires_approval')->default(false)->comment('Whether registration requires manual approval');
                $table->boolean('requires_registration')->default(false);
                $table->unsignedInteger('max_participants')->nullable()->comment('NULL = unlimited');
                $table->unsignedInteger('current_participants')->default(0)->comment('Denormalized cache, kept in sync by application/trigger');
                $table->string('status', 50)->default('draft'); // draft, published, hidden
                $table->unsignedInteger('version')->default(1);
                $table->string('contact_person', 50)->nullable();
                $table->string('contact_phone', 20)->nullable();
                $table->string('contact_email', 50)->nullable();
                $table->unsignedInteger('view_count')->default(0);
                $table->string('thumbnail', 255)->nullable();
                $table->string('banner', 255)->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                // Indexes
                $table->unique('slug', 'te_slug_unique');

                $table->index('event_category_id', 'te_category_id_idx');
                $table->index('status', 'te_status_idx');
                $table->index('event_type', 'te_event_type_idx');

                $table->index('start_date', 'te_start_date_idx');
                $table->index('end_date', 'te_end_date_idx');

                $table->index('deleted_at', 'te_deleted_at_idx');
                $table->index('updated_at', 'te_updated_at_idx');

                // Composite indexes
                $table->index(
                    ['status', 'start_date'],
                    'te_status_start_date_idx'
                );

                $table->index(
                    ['event_category_id', 'status', 'start_date'],
                    'te_category_status_start_idx'
                );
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
