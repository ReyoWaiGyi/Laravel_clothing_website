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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // 1. Foreign Key to Products table
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // 2. Foreign Key to Users table (Crucial for linking to the reviewer)
            // Assumes your users table is named 'users'
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // 3. Rating and Review Text
            $table->tinyInteger('rating')->unsigned(); // Stores 1 to 5 stars
            $table->text('body')->nullable(); // Your text box content (using text for longer comments)

            $table->timestamps();

            // Optional: Prevent a user from reviewing the same product twice
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
