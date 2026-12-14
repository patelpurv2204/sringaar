<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reconcile product_images on the live MySQL DB: the table existed
     * (bare id/timestamps) so the create-table migration was skipped,
     * leaving the columns Product::images() depends on missing.
     */
    public function up(): void
    {
        if (!Schema::hasTable('product_images')) {
            Schema::create('product_images', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('image')->nullable();
                $table->string('image_title')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('product_images', function (Blueprint $table) {
            if (!Schema::hasColumn('product_images', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable()->index();
            }
            if (!Schema::hasColumn('product_images', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('product_images', 'image_title')) {
                $table->string('image_title')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
