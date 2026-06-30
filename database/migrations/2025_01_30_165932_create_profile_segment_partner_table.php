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
        Schema::create('profile_segment_partner', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('segment_partner_uuid')->nullable()->constrained('segment_partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['profile_id', 'segment_partner_uuid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        return;
        Schema::dropIfExists('profile_segment_partner');
    }
};
