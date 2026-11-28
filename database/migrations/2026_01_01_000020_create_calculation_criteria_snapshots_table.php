<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('calculation_criteria_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_run_id')->constrained('calculation_runs')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->string('criterion_code');
            $table->string('criterion_name');
            $table->string('attribute');
            $table->decimal('weight', 12, 8);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('calculation_criteria_snapshots'); }
};
