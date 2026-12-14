<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'item_no')) {
                $table->integer('item_no')->nullable()->after('id');
            }
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('item_no');
            }
            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'slug')) {
                $table->text('slug')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'page_title')) {
                $table->text('page_title')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->after('page_title');
            }
            if (!Schema::hasColumn('products', 'image')) {
                $table->text('image')->nullable()->after('price');
            }
            if (!Schema::hasColumn('products', 'image_title')) {
                $table->text('image_title')->nullable()->after('image');
            }
            if (!Schema::hasColumn('products', 'discounted_price')) {
                $table->decimal('discounted_price', 10, 2)->nullable()->after('image_title');
            }
            if (!Schema::hasColumn('products', 'quantity')) {
                $table->integer('quantity')->nullable()->after('discounted_price');
            }
            if (!Schema::hasColumn('products', 'status')) {
                $table->integer('status')->default(1)->nullable()->after('quantity');
            }
        });

        // Fix the two columns whose live types diverge from the repo definition.
        // MySQL-only (SQLite does not support ALTER .. MODIFY).
        if (DB::connection()->getDriverName() === 'mysql') {
            if (Schema::hasColumn('products', 'sku')) {
                DB::statement('ALTER TABLE products MODIFY sku VARCHAR(255) NULL UNIQUE');
            }
            if (Schema::hasColumn('products', 'price')) {
                DB::statement('ALTER TABLE products MODIFY price DECIMAL(10, 2) NULL');
            }
        }

        // Add the showcase flags the homepage relies on (e.g. PageController@home).
        if (!Schema::hasColumn('products', 'is_featured')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_featured')->default(false)->after('status');
            });
        }
        if (!Schema::hasColumn('products', 'is_new')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_new')->default(false)->after('is_featured');
            });
        }

        // Preserve the current storefront behaviour (hardcoded sku lists from legacy seed).
        if (Schema::hasColumn('products', 'sku')) {
            DB::table('products')->whereIn('sku', ['p1', 'p2', 'p3', 'p4'])->update(['is_featured' => true]);
        }
        if (Schema::hasColumn('products', 'sku')) {
            DB::table('products')->whereIn('sku', ['p5', 'p6', 'p7', 'p9'])->update(['is_new' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_featured', 'is_new']);
        });
    }
};
