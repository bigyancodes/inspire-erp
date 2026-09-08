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
        Schema::create('passport_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamp('movement_date');
            $table->string('from_location');
            $table->string('to_location');
            $table->foreignId('handled_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('receiver_name')->nullable();
            $table->string('purpose');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passport_movements');
    }
};
