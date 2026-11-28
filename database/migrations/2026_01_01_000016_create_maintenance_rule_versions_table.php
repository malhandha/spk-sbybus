<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('maintenance_rule_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_rule_id')->constrained('maintenance_rules')->restrictOnDelete();
            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->string('interval_type');
            $table->decimal('interval_value', 12, 2);
            $table->decimal('warning_threshold', 12, 2)->nullable();
            $table->timestamp('effective_from');
            $table->text('change_notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('maintenance_rule_versions'); }
};
