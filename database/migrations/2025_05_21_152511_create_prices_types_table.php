<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('price_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->default('');
            $table->string('currency')->default('');
            $table->string('formula')->nullable()->default('');
            $table->uuid('parent_uuid')->nullable();
            $table->float('markup')->nullable()->default(0);
            $table->string('teg_site')->nullable()->default('');
            $table->timestamps();

        });

        // Добавляем внешний ключ после создания таблицы
        Schema::table('price_types', function (Blueprint $table) {
            $table->foreign('parent_uuid')
                ->references('uuid')
                ->on('price_types')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }


    public function down()
    {
        Schema::dropIfExists('price_types');
    }
};
