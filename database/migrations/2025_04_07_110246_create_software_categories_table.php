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
        Schema::create('software_categories', function (Blueprint $table) {
            $table->id('softwarecategory_id'); // Primary Key
            $table->string('category_name', 100)->unique();
            $table->text('description')->nullable();
            $table->string('delete_status', 20)->default('Available');
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software_categories');
    }
};
