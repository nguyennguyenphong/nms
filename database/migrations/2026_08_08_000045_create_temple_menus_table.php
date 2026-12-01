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
        if (! Schema::hasTable('temple_menus')) {
            Schema::create('temple_menus', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->text('title')->comment('Multilingual title (usually JSON format, e.g. {"vi":"..."})');
                $table->string('slug', 255)->nullable()->comment('Static URL segment for SEO');
                $table->string('link', 255)->nullable()->comment('Absolute or relative URL');
                $table->string('icon', 100)->nullable();
                $table->string('target')->default('_self');
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->integer('display_order')->default(0);
                $table->integer('depth')->default(0)->comment('0=root, 1=child, 2=grandchild...');
                $table->string('guard_name', 50)->default('web')->comment('web | admin | api');
                $table->string('visibility')->default('all');
                $table->string('type', 50)->default('custom')->comment('category | post | page | custom');
                $table->unsignedBigInteger('reference_id')->nullable()->comment('ID of the related record when type != custom');
                $table->boolean('is_active')->default(true);
                $table->boolean('is_system')->default(false)->comment('true = system menu, cannot be deleted');
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['code', 'slug', 'parent_id', 'reference_id'], 'temple_menus_idx');
                $table->foreign('parent_id', 'fk_temple_menus_parent')->references('id')->on('temple_menus')->onUpdate('cascade')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temple_menus');
    }
};
