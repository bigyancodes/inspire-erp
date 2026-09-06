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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_code', 30)->unique()->index();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('gender', 10)->default('male'); // male, female, other
            $table->date('date_of_birth')->nullable();
            $table->string('passport_number', 30)->unique()->index();
            $table->date('passport_issue_date')->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->string('passport_issue_place')->nullable();
            $table->string('phone', 30);
            $table->string('alt_phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('district')->nullable();
            $table->string('province')->nullable();
            $table->text('address')->nullable();
            $table->string('experience_type', 20)->default('fresher'); // fresher, returnee
            $table->text('experience_details')->nullable();
            $table->string('medical_status', 20)->default('pending'); // pending, fit, unfit
            $table->string('status', 30)->default('registered')->index(); // registered, shortlisted, interview, selected, visa_applied, visa_received, deployed, rejected, cancelled

            // Assignment fields
            $table->foreignId('demand_id')->nullable()->constrained('demands')->nullOnDelete();
            $table->foreignId('demand_job_id')->nullable()->constrained('demand_jobs')->nullOnDelete();
            $table->foreignId('pro_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
