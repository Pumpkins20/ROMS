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
        Schema::create('beans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Ethiopia Yirgacheffe"
            $table->string('origin'); // e.g., "Ethiopia"
            $table->string('varietas')->nullable(); // e.g., "Heirloom"
            $table->string('process')->nullable(); // e.g., "Natural", "Washed"
            $table->decimal('density', 5, 2)->nullable(); // g/mL, e.g., 0.68
            $table->decimal('moisture', 5, 2)->nullable(); // %, e.g., 11.5
            $table->decimal('stock', 10, 2)->default(0); // in kg
            $table->string('supplier')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beans');
    }
};
