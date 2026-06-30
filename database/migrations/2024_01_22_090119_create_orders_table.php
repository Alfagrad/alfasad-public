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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('agreement_uuid')->constrained('agreements', 'uuid')->cascadeOnUpdate();
            $table->string('calculation');
            $table->foreignId('delivery_id')->constrained()->cascadeOnUpdate();
            $table->foreignUuid('delivery_partner_uuid')->nullable()->constrained('partners', 'uuid')->cascadeOnUpdate();
            $table->string('address')->nullable();
            $table->integer('savings')->nullable()->default(0);
            $table->float('weight', 10)->nullable()->default(0);
            $table->float('price', 10)->nullable()->default(0);
            $table->boolean('is_send')->nullable()->default(0);
            $table->boolean('personal_discount')->nullable()->comment('Персональная скидка клиента');
            $table->boolean('general_discount')->nullable()->comment('Сумма скидок доставки и');
            $table->text('comment')->nullable();
            $table->string('client_name')->nullable()->comment('Для сервиса');
            $table->string('client_phone')->nullable()->comment('Для сервиса');
            $table->string('item_name')->nullable()->comment('Для сервиса');
            $table->foreignUuid('item_uuid')->nullable()->comment('Для сервиса')->constrained('items', 'uuid');
            $table->integer('item_id_1c')->unsigned()->nullable()->comment('Для сервиса');
            $table->string('item_sn')->nullable()->comment('Для сервиса');
            $table->date('item_sale_date')->nullable()->comment('Для сервиса');
            $table->string('item_defect')->nullable()->comment('Для сервиса');
            $table->string('item_diagnostic')->nullable()->comment('Для сервиса');
            $table->integer('conclusion')->nullable()->default(0);
            $table->integer('act')->nullable()->default(0);
            $table->boolean('is_replay')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
