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
        Schema::create('additional_fields', function (Blueprint $table) {
            $table->unsignedBigInteger('additional_field_id')->autoIncrement();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->string('label');
            $table->string('type');
            $table->string('name');
            $table->string('placeholder')->nullable();
            $table->string('delete_status');
            $table->timestamps();


            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('additional_fields');
    }
};
// CREATE TABLE additional_fields (
//     additional_field_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//     category_id BIGINT UNSIGNED NOT NULL,
//     label VARCHAR(255) NOT NULL,
//     type VARCHAR(255) NOT NULL,
//     name VARCHAR(255) NOT NULL,
//     placeholder VARCHAR(255) DEFAULT NULL,
//     delete_status VARCHAR(255) NOT NULL,
//     created_at TIMESTAMP NULL DEFAULT NULL,
//     updated_at TIMESTAMP NULL DEFAULT NULL,
//     FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
// );
