<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('maintenance_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_item_id')->constrained('maintenance_items')->restrictOnDelete();
            $table->foreignId('vehicle_model_id')->nullable()->constrained('vehicle_models')->nullOnDelete();
            $table->string('interval_type');
            $table->decimal('interval_value', 12, 2);
            $table->decimal('warning_threshold', 12, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('maintenance_rules'); }
};
