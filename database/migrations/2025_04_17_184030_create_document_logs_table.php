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
        Schema::create('document_logs', function (Blueprint $table) {
            $table->bigIncrements('document_logs_id'); // Custom Primary Key
            $table->unsignedBigInteger('product_id');
            $table->string('document_title');
            $table->enum('document_type', ['delivery', 'repair']);
            $table->string('reason');
            $table->string('destination')->nullable();
            $table->date('return_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_logs');
    }
};
