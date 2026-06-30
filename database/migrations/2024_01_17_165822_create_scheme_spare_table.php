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
        Schema::create('scheme_spare', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid("scheme_uuid")->constrained('schemes', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid("spare_uuid")->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['scheme_uuid', 'spare_uuid']);
            $table->string('name')->nullable();
            $table->integer('position');
            $table->integer('amount')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheme_spare');
    }
};
