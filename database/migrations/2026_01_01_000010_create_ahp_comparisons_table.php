<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('ahp_profiles')->cascadeOnDelete();
            $table->foreignId('criterion_a_id')->constrained('criteria')->restrictOnDelete();
            $table->foreignId('criterion_b_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('comparison_value', 12, 8);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ahp_comparisons'); }
};
