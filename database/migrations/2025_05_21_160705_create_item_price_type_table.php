<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_price_type', function (Blueprint $table) {
            $table->id();
            $table->uuid('item_uuid');
            $table->uuid('price_type_uuid');
            $table->double('value');
            $table->timestamps();

            $table->foreign('item_uuid')->references('uuid')->on('items')->onDelete('cascade');
            $table->foreign('price_type_uuid')->references('uuid')->on('price_types')->onDelete('cascade');

            $table->unique(['item_uuid', 'price_type_uuid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_price_type');
    }
};
