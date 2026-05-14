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
        Schema::create('roast_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bean_id')->constrained('beans')->onDelete('cascade');
            $table->string('batch_code')->unique();
            $table->date('roast_date');
            $table->decimal('weight_in', 10, 2); // in kg
            $table->decimal('weight_out', 10, 2)->nullable(); // in kg
            $table->integer('duration')->nullable(); // in minutes
            $table->json('temperature_log')->nullable(); // [{time: 0, temp: 150}, {time: 60, temp: 180}, ...]
            $table->integer('first_crack_time')->nullable(); // in seconds
            $table->integer('second_crack_time')->nullable(); // in seconds
            $table->enum('status', ['pending', 'roasting', 'done'])->default('pending');
            $table->text('notes')->nullable();
            $table->string('report_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for better query performance
            $table->index('status');
            $table->index('roast_date');
            $table->index('batch_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roast_batches');
    }
};
