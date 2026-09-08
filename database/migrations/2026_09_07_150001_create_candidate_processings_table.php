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
        Schema::create('candidate_processings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->unique()->constrained('candidates')->cascadeOnUpdate()->cascadeOnDelete();

            // Stage 1: Medical Screening
            $table->string('medical_center')->nullable();
            $table->date('medical_date')->nullable();
            $table->date('medical_expiry_date')->nullable();
            $table->string('medical_report_number')->nullable();
            $table->string('medical_status', 20)->default('pending'); // pending, fit, unfit
            $table->text('medical_notes')->nullable();

            // Stage 2: Ministry of Labour (MOL) / Calling Permit
            $table->string('mol_reference')->nullable();
            $table->date('mol_submission_date')->nullable();
            $table->date('mol_approval_date')->nullable();
            $table->date('mol_expiry_date')->nullable();
            $table->string('mol_status', 20)->default('pending'); // pending, approved, rejected
            $table->text('mol_notes')->nullable();

            // Stage 3: Visa Processing & Endorsement
            $table->string('visa_number')->nullable();
            $table->string('visa_type')->nullable(); // Employment Visa, Work Permit, Entry Visa
            $table->date('visa_application_date')->nullable();
            $table->date('visa_issue_date')->nullable();
            $table->date('visa_expiry_date')->nullable();
            $table->string('visa_status', 20)->default('pending'); // pending, applied, received, rejected
            $table->text('visa_notes')->nullable();

            // Stage 4: FEIMS / Labour Clearance
            $table->string('feims_sticker_number')->nullable();
            $table->string('insurance_policy_number')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            $table->string('welfare_deposit_receipt')->nullable();
            $table->date('labour_approval_date')->nullable();
            $table->string('labour_status', 20)->default('pending'); // pending, approved, rejected
            $table->text('labour_notes')->nullable();

            // Stage 5: Flight & Deployment
            $table->string('airline_name')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('ticket_pnr')->nullable();
            $table->date('flight_date')->nullable();
            $table->time('departure_time')->nullable();
            $table->string('departure_airport')->default('KTM - Tribhuvan International Airport');
            $table->string('transit_airport')->nullable();
            $table->string('destination_airport')->nullable();
            $table->string('deployment_status', 20)->default('pending'); // pending, ticket_issued, departed, cancelled
            $table->date('deployment_date')->nullable();
            $table->text('deployment_notes')->nullable();

            // Meta
            $table->string('current_stage', 20)->default('medical'); // medical, mol, visa, labour, deployment, completed
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_processings');
    }
};
