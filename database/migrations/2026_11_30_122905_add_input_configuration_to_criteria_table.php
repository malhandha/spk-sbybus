<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->string('input_type', 20)
                ->default('number')
                ->after('attribute');

            $table->unsignedInteger('scale_min')
                ->nullable()
                ->after('input_type');

            $table->unsignedInteger('scale_max')
                ->nullable()
                ->after('scale_min');

            $table->json('scale_labels')
                ->nullable()
                ->after('scale_max');
        });
    }

    public function down(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->dropColumn([
                'input_type',
                'scale_min',
                'scale_max',
                'scale_labels',
            ]);
        });
    }
};
