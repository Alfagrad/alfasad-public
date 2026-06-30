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
        Schema::create('profile_realizations', function (Blueprint $table) {
            $table->id();
            $table->integer('unp')->unsigned()->unique();
            $table->decimal('realization_sum', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('unp')
                ->references('unp')
                ->on('profiles')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_realizations');
    }
};
