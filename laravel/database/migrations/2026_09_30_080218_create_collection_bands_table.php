<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_bands', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow');              // 'FESTIVE 2026'
            $table->string('title');                // 'Festive of Lights'
            $table->text('description');
            $table->string('image');
            $table->string('link_url')->nullable(); // CTA target
            $table->string('link_text')->default('SHOP THE EDIT');
            $table->boolean('flip')->default(false); // alternate layout
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_bands');
    }
};
