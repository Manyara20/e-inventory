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
        Schema::create('Assign_History', function (Blueprint $table) {
            $table->bigIncrements('assign_history_id');
            $table->foreignId('assign_id')->constrained('Assign')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Assuming you have a users table
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('staff_name');
            $table->date('assign_date');
            $table->string('KFS_number');
            $table->string('conservancy');
            $table->string('county');
            $table->string('directorate_name');
            $table->string('department_name');
            $table->string('section_name');
            $table->string('unit_name');
            $table->boolean('delete_status')->default(false);
            $table->string('transfer_reason')->nullable();
            $table->string('return_reason')->nullable();
            $table->string('reject_reason')->nullable();
            $table->string('status');
            $table->timestamps();
            $table->timestamp('old_created_at')->nullable();
            $table->timestamp('old_updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Assign_History');
    }
};
