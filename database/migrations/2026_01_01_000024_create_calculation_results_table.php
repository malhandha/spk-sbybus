<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('calculation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_run_id')->constrained('calculation_runs')->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->string('bus_code_snapshot');
            $table->decimal('preference_value', 16, 8);
            $table->unsignedInteger('ranking');
            $table->string('maintenance_category')->nullable();
            $table->timestamps();
            $table->unique(['calculation_run_id', 'bus_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('calculation_results'); }
};
