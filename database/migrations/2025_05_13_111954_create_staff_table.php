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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('assistant_uuid')->nullable()->default(null);
            $table->boolean('invalid')->default(0);
            $table->string('email')->default('');
            $table->string('name')->default('');
            $table->string('fio')->default('');
            $table->string('gender')->default('');
            $table->string('position')->default('');
            $table->boolean('saler')->default(0);
            $table->string('phone')->default('');
            $table->string('viber')->default('');
            $table->string('skype')->default('');
            $table->integer('bitrix')->nullable()->default(0);
            $table->timestamps();
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->foreign('assistant_uuid')
                ->references('uuid')
                ->on('staff')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
