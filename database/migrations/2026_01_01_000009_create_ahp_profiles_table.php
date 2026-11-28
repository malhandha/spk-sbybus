<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operator_id')->constrained('operators')->restrictOnDelete();
            $table->foreignId('route_id')->constrained('routes')->restrictOnDelete();
            $table->string('vehicle_type');
            $table->string('profile_name');
            $table->decimal('consistency_ratio', 12, 8)->nullable();
            $table->string('validation_status');
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ahp_profiles'); }
};
