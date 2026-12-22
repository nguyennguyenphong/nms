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
        if (! Schema::hasTable('export_templates')) {
            Schema::create('export_templates', function (Blueprint $table) {
                $table->id();
                $table->string('model_type', 255)->nullable()->index()->comment('Soft link to Eloquent model class, e.g. App\\Models\\Donation');
                $table->string('name', 255);
                $table->string('slug', 255)->unique();
                $table->string('type')->default('other');
                $table->text('description')->nullable();
                $table->longText('html_content')->comment('HTML template content with placeholder variables');
                $table->longText('css_content')->nullable()->comment('Custom CSS styling for the template');
                $table->json('variables')->comment('JSON array of valid variables and metadata, e.g. [{"name":"donor_name","type":"string","label":"Tên người cúng dường"}]');
                $table->string('orientation')->default('portrait');
                $table->string('paper_size', 50)->default('A4');
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['is_active', 'type'], 'export_templates_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('export_templates');
    }
};
