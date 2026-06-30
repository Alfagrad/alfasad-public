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
        Schema::create('partner_segment_partner', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('segment_partner_uuid')->constrained('segment_partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('partner_uuid')->constrained('partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['segment_partner_uuid', 'partner_uuid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_segment_partner');
    }
};
