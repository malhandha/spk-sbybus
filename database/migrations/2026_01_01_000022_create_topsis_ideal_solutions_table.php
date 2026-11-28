<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('topsis_ideal_solutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_run_id')->constrained('calculation_runs')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('positive_ideal', 16, 8);
            $table->decimal('negative_ideal', 16, 8);
            $table->timestamps();
            $table->unique(['calculation_run_id', 'criterion_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('topsis_ideal_solutions'); }
};
