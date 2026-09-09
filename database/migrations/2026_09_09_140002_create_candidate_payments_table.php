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
        Schema::create('candidate_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 30)->unique()->index();
            $table->foreignId('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 30)->default('cash'); // cash, bank_transfer, cheque, digital_wallet, pos
            $table->string('payment_type', 30)->default('service_charge'); // service_charge, advance, medical, visa_fee, orientation, ticket, other
            $table->string('reference_number', 100)->nullable();
            $table->date('receipt_date');
            $table->foreignId('received_by')->constrained('users');
            $table->string('status', 20)->default('valid')->index(); // valid, cancelled
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_payments');
    }
};
