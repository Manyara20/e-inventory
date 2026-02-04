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
        Schema::table('product_software_assignments', function (Blueprint $table) {
            //
            $table->bigIncrements('assign_softwareproduct_id'); // ✅ Renamed Primary Key
            $table->unsignedBigInteger('user_id')->nullable()->after('assign_softwareproduct_id');
            $table->unsignedBigInteger('product_id')->nullable(); // ✅ Can be NULL for standalone
            $table->string('product_serial_no')->nullable(); // ✅ Serial No.
            $table->unsignedBigInteger('software_products_id');
            $table->string('license_key')->nullable(); // ✅ Optional License Key
            $table->string('assigned_by')->nullable(); // ✅ Who did the assignment
            $table->date('assigned_date')->nullable();
            $table->text('remarks')->nullable(); // ✅ Any comments
            $table->string('status')->default('assigned')->after('remarks'); // Add status column after remarks
            $table->timestamps();

            // Foreign Keys
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('set null');
            $table->foreign('software_products_id')->references('software_products_id')->on('software_products')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_software_assignments', function (Blueprint $table) {
            //
        });
    }
};
