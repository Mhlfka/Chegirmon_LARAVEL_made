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
            // Ownership (shop)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Product info
            $table->string('brand');
            $table->string('model');
            // Filters
            $table->enum('gender', ['MAN', 'WOMAN', 'KIDS']);
            $table->enum('type', ['TORSO', 'LEGS', 'SHOES', 'ACCESSORIES']);
            // Prices
            $table->decimal('original_price', 8, 2);
            $table->decimal('discount_price', 8, 2);
            // Discount deadline
            $table->date('discount_end');
            // Image
            $table->string('image')->nullable();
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
