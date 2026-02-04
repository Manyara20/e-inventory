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
        Schema::create('software_products', function (Blueprint $table) {
            $table->bigIncrements('software_products_id'); // Primary Key
            $table->unsignedBigInteger('user_id'); // Foreign Key
            //$table->unsignedBigInteger('product_id'); // Foreign Key
            $table->string('software_name', 255); // Software Name
            $table->string('version', 50)->nullable();
            $table->string('license_type', 50)->nullable();
            $table->text('license_key')->nullable();
            $table->integer('num_licenses')->nullable();
            $table->integer('total_licenses')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('renewal_date')->nullable();
            $table->string('vendor', 255)->nullable();
            $table->date('installation_date')->nullable();
            //$table->string('assigned_to', 255)->nullable();
            $table->string('category', 100)->nullable();
            $table->text('compliance_info')->nullable();
            $table->string('delete_status', 50)->default('Available');
            $table->timestamps();

            // Foreign Key Constraint
            // $table->foreign('product_id')
            //     ->references('product_id')
            //     ->on('products')
            //     ->onDelete('cascade'); // Cascade Delete
            // Add foreign key constraint to users table
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software_products');
    }
};
