<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('topsis_distances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_run_id')->constrained('calculation_runs')->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->decimal('distance_positive', 16, 8);
            $table->decimal('distance_negative', 16, 8);
            $table->decimal('preference_value', 16, 8);
            $table->timestamps();
            $table->unique(['calculation_run_id', 'bus_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('topsis_distances'); }
};
