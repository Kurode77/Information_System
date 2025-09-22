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
        Schema::create('contact_information', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'phone', 'email', 'address', 'social_media'
            $table->string('label'); // 'WhatsApp', 'Instagram', 'LinkedIn', dll
            $table->string('value'); // Nomor HP, alamat email, URL social media
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // Nama icon atau class
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true); // Tampil di public atau tidak
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['type', 'is_active', 'is_public']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_information');
    }
};