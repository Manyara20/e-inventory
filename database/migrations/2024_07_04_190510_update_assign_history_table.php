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
        Schema::table('Assign_History', function (Blueprint $table) {
            $table->unsignedBigInteger('assign_id')->change();
            $table->unsignedBigInteger('user_id')->change();
            $table->unsignedBigInteger('product_id')->change();

            // Ensure indexes on foreign key columns
            $table->index('assign_id');
            $table->index('user_id');
            $table->index('product_id');

            // Drop existing foreign key constraints if they exist
            DB::statement('ALTER TABLE Assign_History DROP FOREIGN KEY IF EXISTS assign_history_assign_id_foreign');
            DB::statement('ALTER TABLE Assign_History DROP FOREIGN KEY IF EXISTS assign_history_user_id_foreign');
            DB::statement('ALTER TABLE Assign_History DROP FOREIGN KEY IF EXISTS assign_history_product_id_foreign');
        
        
            // Add foreign key constraints
            $table->foreign('assign_id')->references('id')->on('Assign')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Assign_History', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['assign_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['product_id']);
        });
    }
};
