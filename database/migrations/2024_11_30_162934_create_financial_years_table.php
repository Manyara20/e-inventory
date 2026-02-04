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
        Schema::create('financial_years', function (Blueprint $table) {
            $table->bigIncrements('financial_id');
            $table->string('year_name');  // Year Name (e.g., 2024)
            $table->date('start_date');   // Start Date of the Financial Year
            $table->date('end_date');     // End Date of the Financial Year
            $table->boolean('is_active')->default(true);  // Active status of the Financial Year
            $table->enum('delete_status', ['Active', 'Deleted'])->default('Active');  // Delete status
            $table->timestamps();  // Created At and Updated At timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_years');
    }
};
