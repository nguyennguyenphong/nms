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
        if (! Schema::hasTable('temple_heroes')) {
            Schema::create('temple_heroes', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->nullable();
                $table->unsignedBigInteger('menu_id')->nullable();
                $table->tinyInteger('display_type')->default(1);
                $table->string('hero_mode', 40)->default('image_text');
                $table->string('title', 200);
                $table->text('description')->nullable();
                $table->string('background_image', 255)->nullable();
                $table->string('background_color', 30)->nullable()->default('#7c2d12');
                $table->string('text_color', 30)->nullable()->default('#ffffff');
                $table->string('cta_text', 100)->nullable();
                $table->string('cta_link', 500)->nullable();
                $table->unsignedTinyInteger('overlay_opacity')->default(40);
                $table->unsignedSmallInteger('marquee_speed')->default(30);
                $table->unsignedSmallInteger('autoplay_interval')->default(5000);
                $table->integer('display_order')->default(0);
                $table->json('items')->nullable()->comment('Slides or marquee items: [{title, subtitle, image, link}]');
                $table->string('source_type', 100)->nullable()->comment('e.g. temple_news, temple_events - for auto-populated hero sliders');
                $table->unsignedTinyInteger('source_limit')->nullable()->default(5);
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['menu_id', 'is_active'], 'temple_heroes_idx');
                $table->foreign('menu_id', 'fk_temple_heroes_menu')->references('id')->on('temple_menus')->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_heroes');
    }
};
