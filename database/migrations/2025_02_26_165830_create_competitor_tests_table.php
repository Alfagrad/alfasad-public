<?php

use App\Models\CompetitorTest;
use App\Models\Item;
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
        Schema::create('competitor_tests', function (Blueprint $table) {
            $table->id();
            $table->integer('item_id_1c')->constrained('items', 'id_1c')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('comment')->nullable();
            $table->float('min_price', 7, 2)->default(0);
            $table->float('opt_price', 7, 2)->default(0);
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('app.is_prod')) {
            return;
        }
        Schema::dropIfExists('competitor_tests');
    }
};
