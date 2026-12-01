<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mural_inspections', function (Blueprint $table) {
            $table->id();

            // Administrator who created the inspection
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('mural_code');
            $table->string('mural_name');

            $table->string('site_type');

            $table->date('inspection_date');

            $table->string('condition');

            $table->unsignedTinyInteger('affected_area_percent');

            $table->text('inspection_notes');

            // Automatically calculated by the application
            $table->string('follow_up_priority');

            $table->timestamps();

            // Prevent duplicate inspections for the same mural on the same date
            $table->unique(
                ['mural_code', 'inspection_date'],
                'unique_mural_inspection_date'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mural_inspections');
    }
};
