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
        Schema::create('about_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique(); // 'what_is', 'vision', 'mission', 'history', dll
            $table->string('section_title');
            $table->longText('content');
            $table->text('featured_image')->nullable();
            $table->json('gallery_images')->nullable(); // Array gambar pendukung
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['section_key', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_page_contents');
    }
};