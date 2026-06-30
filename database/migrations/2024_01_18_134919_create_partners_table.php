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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->unique('uuid');
            $table->foreignUuid('parent_uuid')->nullable()->constrained('partners', 'uuid')->nullOnDelete()->cascadeOnUpdate();
            $table->string('name')->nullable();
            $table->string('address', 510)->nullable()->comment('Адрес магазина');
            $table->string('warehouse', 510)->nullable()->comment('Адрес склада');
            $table->string('manager')->nullable();
            $table->string('phone')->nullable();
            $table->string('site')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('brands', 510)->nullable();
            $table->string('logo')->nullable();
            $table->boolean('deleted')->nullable()->default(0)->comment('1 - помечен на удаление в 1с8');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
