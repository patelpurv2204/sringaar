<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store the buyer's email (so we can send their bill) and a snapshot of
     * the purchased lines (so both notification emails can say what was bought).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'customer_email')) {
                $table->string('customer_email', 255)->nullable()->after('customer_address');
            }
            if (!Schema::hasColumn('orders', 'items')) {
                $table->text('items')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'customer_email')) {
                $table->dropColumn('customer_email');
            }
            if (Schema::hasColumn('orders', 'items')) {
                $table->dropColumn('items');
            }
        });
    }
};
