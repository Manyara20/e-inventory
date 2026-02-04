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
        Schema::create('open_previous', function (Blueprint $table) {
            $table->bigIncrements('open_previous_id');
            $table->unsignedBigInteger('financial_id');
            $table->unsignedBigInteger('closed_financial_id')->nullable();
            $table->string('reason');
            $table->timestamp('reopened_at');
            $table->timestamps();

            $table->foreign('financial_id')->references('financial_id')->on('financial_years')->onDelete('cascade');
            $table->foreign('closed_financial_id')->references('financial_id')->on('financial_years')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('open_previous');
    }
};
