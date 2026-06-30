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
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('serial');
            $table->date('receipt_date');
            $table->date('shipment_date');
            $table->date('check_date');
            $table->integer('return_item')->default(0)->comment('0-Не установлен, 1-Возврат, 2-Замена');
            $table->integer('repair_type')->default(0)->comment('0-платный, 1-бесплатный');
            $table->double('repair_sum', 8, 2);
            $table->integer('paid')->default(0)->comment('0-не оплачен, 1-оплачен');
            $table->string('name');
            $table->boolean('state');
            $table->text('comment');
            $table->text('works');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
