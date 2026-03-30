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

            // Primary Key
            $table->id();

            // Foreign Key to Categories
            // This links each product to a category record
            $table->foreignId('category_id')
                ->constrained() // This assumes your category table is named 'categories'
                ->onUpdate('cascade')
                ->onDelete('cascade'); // Delete products if the parent category is deleted

            // Product Details
            $table->string('name');
            $table->integer('qty')->default(0);// Optional: A long description field
            $table->decimal('price', 8, 2); // Price, e.g., 999999.99

            // Product Image and Status
            $table->string('image')->nullable(); // Path to the uploaded image file
            $table->boolean('status')->default(true); // 1 for Active, 0 for Inactive

            // Timestamps
            $table->timestamps();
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
