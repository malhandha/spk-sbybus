<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();
            $table->foreignId('maintenance_rule_id')->constrained('maintenance_rules')->restrictOnDelete();
            $table->foreignId('rule_version_id')->nullable()->constrained('maintenance_rule_versions')->nullOnDelete();
            $table->foreignId('performed_by')->constrained('users')->restrictOnDelete();
            $table->decimal('service_odometer', 12, 2);
            $table->date('performed_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('maintenance_records'); }
};
