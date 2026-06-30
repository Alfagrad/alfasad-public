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
        Schema::create('warranty_products', function (Blueprint $table) {
            $table->id();
            $table->uuid('item_uuid');
            $table->foreign('item_uuid')->references('uuid')->on('items')->onDelete('restrict');
            $table->string('item_name');
            $table->string('serial_number');
            $table->date('sale_date');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warranty_products');
    }
};
