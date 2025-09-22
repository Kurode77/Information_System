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
        Schema::create('internship_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_program_id')->constrained()->onDelete('cascade');
            $table->string('student_name');
            $table->string('student_id'); // NIM
            $table->string('email');
            $table->string('phone');
            $table->string('department'); // Jurusan
            $table->string('semester');
            $table->decimal('gpa', 3, 2)->nullable(); // IPK
            $table->text('motivation_letter')->nullable();
            $table->text('cv_path')->nullable(); // Path file CV
            $table->text('portfolio_path')->nullable(); // Path file portfolio
            $table->json('additional_documents')->nullable(); // Dokumen tambahan
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->text('notes')->nullable(); // Catatan admin
            $table->timestamps();
            
            $table->index(['internship_program_id', 'status']);
            $table->unique(['internship_program_id', 'student_id']); // Prevent duplicate registration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_registrations');
    }
};