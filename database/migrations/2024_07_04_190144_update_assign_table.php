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
        Schema::table('Assign', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('user_id')->change();
            $table->unsignedBigInteger('product_id')->change();

            // Drop existing foreign key constraints if they exist
            DB::statement('ALTER TABLE Assign DROP FOREIGN KEY IF EXISTS assign_user_id_foreign');
            DB::statement('ALTER TABLE Assign DROP FOREIGN KEY IF EXISTS assign_product_id_foreign');
            
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Assign', function (Blueprint $table) {
            //
            $table->dropForeign(['user_id']);
            $table->dropForeign(['product_id']);
        });
    }
};
