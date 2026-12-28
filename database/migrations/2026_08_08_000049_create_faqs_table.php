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
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 255)->nullable();
                $table->string('category', 100)->default('general')->comment('FaqCategory enum');
                $table->string('question', 500);
                $table->text('answer')->nullable();
                $table->string('asker_name', 150)->nullable();
                $table->string('asker_email', 150)->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('show_on_website')->default(true);
                $table->boolean('send_email_on_answer')->default(true);
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(1);
                $table->timestamp('answered_at')->nullable();
                $table->timestamp('email_sent_at')->nullable();
                $table->unsignedBigInteger('answered_by')->nullable();
                $table->softDeletes();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->index(['category', 'is_active', 'show_on_website'], 'faqs_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
