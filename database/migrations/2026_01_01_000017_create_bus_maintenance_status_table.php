<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('bus_maintenance_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->foreignId('maintenance_rule_id')->constrained('maintenance_rules')->restrictOnDelete();
            $table->decimal('last_service_odometer', 12, 2)->nullable();
            $table->date('last_service_date')->nullable();
            $table->decimal('next_due_odometer', 12, 2)->nullable();
            $table->date('next_due_date')->nullable();
            $table->string('status');
            $table->timestamps();
            $table->unique(['bus_id', 'maintenance_rule_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('bus_maintenance_status'); }
};
