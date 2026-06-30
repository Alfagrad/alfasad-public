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
        Schema::create('profile_debts', function (Blueprint $table) {
            $table->id();
            $table->integer('unp')->unsigned();
            $table->foreign('unp')->references('unp')->on('profiles')->cascadeOnDelete()->cascadeOnUpdate();
            $table->date('realization_date');
            $table->float('realization_sum');
            $table->date('pay_date');
            $table->float('sum');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_debts');
    }
};
