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
        Schema::create('Return_Histories', function (Blueprint $table) {
            $table->bigIncrements('return_histories_id');
            $table->bigInteger('product_id')->unsigned();
            $table->timestamp('return_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('staff_name', 255);
            $table->string('KFS_number', 255);
            $table->text('return_reason');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Return_Histories');
    }
};
