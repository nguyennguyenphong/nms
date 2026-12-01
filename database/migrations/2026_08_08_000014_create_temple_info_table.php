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
        if (! Schema::hasTable('temple_info')) {
            Schema::create('temple_info', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->default('TEMPLE-MAIN')->unique();
                $table->string('slug', 255)->default('chua-long-khanh')->unique();
                $table->string('name', 255);
                $table->string('slogan', 255);
                $table->string('address', 500);
                $table->integer('founding_year')->nullable();
                $table->string('description', 500)->nullable();
                $table->longText('history')->nullable();
                $table->time('open_hours')->nullable();
                $table->time('close_hours')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('contact_person', 255)->nullable();
                $table->string('facebook_url', 255)->nullable();
                $table->string('youtube_url', 255)->nullable();
                $table->string('tiktok_url', 255)->nullable();
                $table->string('zalo_url', 255)->nullable();
                $table->text('map_embedded')->nullable()->comment('Google Maps embed link or coordinates');
                $table->decimal('map_longitude', 18, 2)->nullable();
                $table->decimal('map_latitude', 18, 2)->nullable();
                $table->string('future_direction_title', 255)->nullable();
                $table->text('orientation_content')->nullable();
                $table->string('orientation_slogan', 255)->nullable();
                $table->string('bank_account_name', 255)->nullable()->comment('Official temple bank account for donations');
                $table->string('bank_account_number', 50)->nullable();
                $table->string('bank_name', 255)->nullable();
                $table->string('tax_code', 50)->nullable()->comment('For issuing donation tax receipts, if applicable');
                $table->string('logo', 255)->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_info');
    }
};
