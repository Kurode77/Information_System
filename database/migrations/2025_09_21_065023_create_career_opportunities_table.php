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
        Schema::create('career_opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('company_name');
            $table->string('company_email')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_website')->nullable();
            $table->text('company_logo')->nullable();
            $table->enum('type', ['job', 'internship']); // pekerjaan atau magang
            $table->string('location');
            $table->enum('work_type', ['onsite', 'remote', 'hybrid'])->default('onsite');
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'freelance'])->default('full_time');
            $table->text('description');
            $table->json('requirements')->nullable(); // Array requirements
            $table->json('benefits')->nullable(); // Array benefits
            $table->string('salary_range')->nullable();
            $table->date('deadline');
            $table->enum('application_type', ['external', 'internal']); // external: redirect ke link, internal: form di web
            $table->text('external_link')->nullable(); // Link Google Form atau platform lain
            $table->json('application_fields')->nullable(); // Field form untuk internal application
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('view_count')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['type', 'is_active']);
            $table->index(['deadline', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_opportunities');
    }
};