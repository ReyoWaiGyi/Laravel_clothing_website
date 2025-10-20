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
        Schema::create('cart__items', function (Blueprint $table) {
            $table->id();

            // 1. Link to the 'carts' table (The Basket Owner)
            // This is the CRITICAL link to the first table!
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');

            // 2. Link to the 'products' table (The Item being purchased)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // 3. Item specific data
            $table->integer('quantity')->default(1);
            $table->decimal('price_at_addition', 10, 2);

            $table->timestamps();

            // Ensures a single product can only appear once per cart, forcing quantity updates
            $table->unique(['cart_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart__items');
    }
};
