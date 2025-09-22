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
        Schema::create('internship_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['internship', 'mbkm']); // magang atau mbkm
            $table->string('company_name');
            $table->string('company_email')->nullable();
            $table->text('company_logo')->nullable();
            $table->text('description');
            $table->json('requirements')->nullable();
            $table->string('duration'); // ex: "3 bulan", "1 semester"
            $table->string('location');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('registration_deadline');
            $table->integer('quota')->nullable();
            $table->json('benefits')->nullable();
            $table->enum('status', ['open', 'closed', 'ongoing', 'completed'])->default('open');
            $table->boolean('is_active')->default(true);
            $table->integer('view_count')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['type', 'status', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_programs');
    }
};