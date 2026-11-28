<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('calculation_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operator_id')->constrained('operators')->restrictOnDelete();
            $table->foreignId('route_id')->constrained('routes')->restrictOnDelete();
            $table->foreignId('profile_id')->constrained('ahp_profiles')->restrictOnDelete();
            $table->foreignId('session_id')->constrained('assessment_sessions')->restrictOnDelete();
            $table->foreignId('calculated_by')->constrained('users')->restrictOnDelete();
            $table->string('vehicle_type');
            $table->decimal('consistency_ratio', 12, 8);
            $table->string('calculation_status');
            $table->timestamp('calculated_at');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('calculation_runs'); }
};
