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
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // links to categories
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // e.g., 29.99
            $table->integer('stock')->default(0); // how many available
            $table->string('image')->nullable(); // main image filename
            $table->string('brand')->nullable(); // e.g., "Nike", "Adidas"
            $table->string('size')->nullable(); // e.g., "M", "L", "32"
            $table->string('color')->nullable(); // e.g., "Red", "Blue"
            $table->boolean('is_active')->default(true); // hide/show product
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
