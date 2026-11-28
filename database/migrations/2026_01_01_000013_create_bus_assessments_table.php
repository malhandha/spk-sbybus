<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('bus_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('assessment_sessions')->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('score', 12, 4);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['session_id', 'bus_id', 'criterion_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('bus_assessments'); }
};
