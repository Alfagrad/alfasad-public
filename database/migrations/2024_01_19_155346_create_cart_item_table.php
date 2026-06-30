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
        Schema::create('cart_item', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('cart_id')->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['item_uuid', 'cart_id']);
            $table->integer('count')->unsigned()->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_item');
    }
};
