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
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('product_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('make_id');
            $table->string('model');
            $table->string('serial_No');
            $table->decimal('price', 8, 2);
            $table->string('condition_status');
            $table->date('purchase_date');
            $table->string('Supplier_name');
            $table->boolean('availability')->default(true);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->foreign('make_id')->references('make_id')->on('makes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};


//$table->json('additional_fields')->nullable(); // Add this column
// Schema::create('products', function (Blueprint $table) {
//     $table->bigIncrements('product_id');
//     $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Assuming you have a users table
//     $table->string('category');
//     $table->string('manufacture');
//     $table->string('model');
//     $table->string('serial_No');
//     $table->string('status');
//     $table->integer('quantity');
//     $table->string('UOM');
//     $table->date('purchase_date');
//     $table->boolean('Can_be_Issued')->default(true);
//     $table->boolean('Can_be_Transferred')->default(true);
//     $table->boolean('Can_be_Ordered')->default(true);
//     $table->string('Supplier_name');
//     $table->timestamps();
// });
