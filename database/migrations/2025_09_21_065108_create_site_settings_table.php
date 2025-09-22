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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'site_name', 'site_description', 'logo', dll
            $table->string('label');
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // 'text', 'textarea', 'file', 'boolean', 'json'
            $table->text('description')->nullable();
            $table->string('group')->default('general'); // Untuk grouping setting
            $table->integer('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['key']);
            $table->index(['group']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};