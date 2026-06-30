<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('item_view_stats', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignUuid('item_uuid')
                ->constrained('items', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->date('date');
            $table
                ->unsignedInteger('authorized_count')
                ->default(0);
            $table
                ->unsignedInteger('anonymous_count')
                ->default(0);

            $table->unique(['item_uuid', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_view_stats');
    }
};
