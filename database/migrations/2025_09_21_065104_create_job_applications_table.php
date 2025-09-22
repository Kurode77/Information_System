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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_opportunity_id')->constrained()->onDelete('cascade');
            $table->json('application_data'); // Data form yang diisi (flexible)
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('applicant_phone')->nullable();
            $table->text('cv_path')->nullable();
            $table->text('cover_letter_path')->nullable();
            $table->json('additional_files')->nullable(); // File tambahan
            $table->enum('status', ['pending', 'reviewed', 'shortlisted', 'rejected'])->default('pending');
            $table->boolean('email_sent')->default(false); // Status pengiriman email ke perusahaan
            $table->timestamp('email_sent_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['career_opportunity_id', 'status']);
            $table->index(['applicant_email', 'career_opportunity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};