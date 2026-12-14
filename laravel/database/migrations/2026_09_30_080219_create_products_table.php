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
        // The base migration (2026_09_28_000000_create_products_table) creates this
        // table, and live databases already have it. Skip so `migrate` stays re-runnable.
        if (Schema::hasTable('products')) {
            return;
        }

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('item_no')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('slug')->nullable();
            $table->text('page_title')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('image')->nullable(); //string
            $table->text('image_title')->nullable(); //string
            $table->decimal('discounted_price', 10, 2)->nullable();
            $table->integer('quantity')->nullable();
            $table->string('sku')->unique()->nullable();
            $table->integer('status')->default(1)->nullable();
            $table->timestamps();

            /* Extra columns the Sringaar storefront renders (cards, quick view, PDP) */
            $table->unsignedTinyInteger('rating')->default(0);   // 1-5
            $table->unsignedInteger('reviews')->default(0);
            $table->string('badge')->nullable();                 // 'Bestseller', 'New', ...
            $table->text('img2')->nullable();                    // hover/alt photo
            $table->text('large')->nullable();                   // large PDP photo
            $table->string('blurb')->nullable();                 // short marketing line
            $table->string('fabric')->nullable();
            $table->string('length')->nullable();
            $table->string('weave')->nullable();
            $table->string('care')->nullable();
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
