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
        Schema::create('item_receipt', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('receipt_uuid')->constrained('receipts', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('count')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('app.is_prod')) {
            return;
        }
        Schema::dropIfExists('item_receipt');
    }
};
