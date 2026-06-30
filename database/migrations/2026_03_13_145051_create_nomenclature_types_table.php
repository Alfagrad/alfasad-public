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
        Schema::create('nomenclature_types', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->unique('uuid');
            $table->string('name');

            $table->foreignUuid('parent_uuid')
                ->nullable()
                ->constrained('nomenclature_types', 'uuid')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nomenclature_types');
    }
};
