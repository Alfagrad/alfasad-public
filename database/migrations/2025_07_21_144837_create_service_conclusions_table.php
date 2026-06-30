<?php

use App\Models\Order;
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
        Schema::create('service_conclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Order::class)->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('requisites');
            $table->date('document_date');
            $table->string('item_name');
            $table->string('item_sn');
            $table->date('item_sale_date');
            $table->date('item_receiving_date');
            $table->string('client_name');
            $table->string('client_phone');
            $table->boolean('guarantee_availability');
            $table->boolean('seller_record');
            $table->text('external_damage');
            $table->text('client_damage_detected');
            $table->text('diagnostic');
            $table->text('damage_reason');
            $table->text('recovery_recommendation');
            $table->string('signature_name');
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
        Schema::dropIfExists('service_conclusions');
    }
};
