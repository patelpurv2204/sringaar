<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_reference')->unique();
            $table->string('customer_name', 255);
            $table->string('customer_phone', 30);
            $table->text('customer_address')->nullable();
            $table->string('payment_method', 30);
            $table->string('razorpay_payment_id', 255)->nullable()->index();
            $table->string('razorpay_order_id', 255)->nullable()->index();
            $table->string('razorpay_signature', 255)->nullable();
            $table->integer('amount')->default(0);
            $table->string('status', 30)->default('paid');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
