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
        Schema::create('demand_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demand_id')->constrained('demands')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('job_category_id')->constrained('job_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('job_title');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('male_quota')->default(0);
            $table->unsignedInteger('female_quota')->default(0);
            $table->decimal('basic_salary', 10, 2);
            $table->string('currency', 10)->default('AED');
            $table->string('food_allowance', 30)->default('provided'); // provided, allowance, self
            $table->decimal('food_allowance_amount', 10, 2)->nullable();
            $table->string('accommodation', 30)->default('provided'); // provided, allowance, self
            $table->string('transportation', 30)->default('provided'); // provided, not_provided
            $table->string('overtime', 30)->default('as_per_law'); // as_per_law, fixed, none
            $table->unsignedSmallInteger('contract_years')->default(2);
            $table->unsignedTinyInteger('working_hours_per_day')->default(8);
            $table->unsignedTinyInteger('working_days_per_week')->default(6);
            $table->string('status', 20)->default('active')->index(); // active, fulfilled, cancelled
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
        Schema::dropIfExists('demand_jobs');
    }
};
