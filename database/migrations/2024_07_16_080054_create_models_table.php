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
        Schema::create('models', function (Blueprint $table) {
            $table->unsignedBigInteger('model_id')->autoIncrement();
            $table->string('model_name');
            $table->unsignedBigInteger('make_id');
            $table->unsignedBigInteger('category_id');
            $table->boolean('delete_status')->default(false);
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('make_id')->references('make_id')->on('makes')->onDelete('cascade');
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('models');
    }
};
