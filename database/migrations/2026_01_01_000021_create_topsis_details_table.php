<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('topsis_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_run_id')->constrained('calculation_runs')->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('raw_score', 16, 8);
            $table->decimal('normalized_value', 16, 8);
            $table->decimal('weighted_value', 16, 8);
            $table->timestamps();
            $table->unique(['calculation_run_id', 'bus_id', 'criterion_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('topsis_details'); }
};
