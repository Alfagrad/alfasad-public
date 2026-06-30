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
        Schema::create('service_acts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Order::class)->cascadeOnDelete()->cascadeOnUpdate();
            $table->date('act_date');
            $table->string('client_name');
            $table->string('company_name');
            $table->text('client_requisites');
            $table->text('company_requisites');
            $table->string('signature_client_name');
            $table->string('signature_director_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_acts');
    }
};
