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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->integer('id_1c')->unsigned()->nullable();
            $table->uuid()->unique();
            $table->integer('category_id_1c')->nullable()->unsigned();
            $table->foreignUuid('category_uuid')->nullable()->constrained('categories', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('name')->nullable();
            $table->foreignUuid('brand_uuid')->nullable()->constrained('brands', 'uuid')->nullOnDelete()->cascadeOnUpdate();
            $table->string('type')->nullable()->comment('обычный, упаковка, комплект');
            $table->integer('edition')->unsigned()->nullable()->default(0);
            // $table->integer('amount')->unsigned()->nullable()->default(0);
            // $table->integer('reserve')->unsigned()->nullable()->default(0);
            // $table->integer('locked')->unsigned()->nullable()->default(0);
            // $table->integer('expected')->unsigned()->nullable()->default(0);
            // $table->date('expected_date')->nullable();
            $table->string('synonyms')->nullable();
            $table->text('content')->nullable();
            $table->text('more_about')->nullable();
            $table->string('apply', 510)->nullable();
            $table->text('equipment')->nullable();
            $table->string('factory')->nullable();
            $table->string('country')->nullable();
            $table->string('vendor_code')->nullable();
            $table->string('barcode', 13)->nullable();
            $table->string('codeTNVD', 14)->nullable();
            $table->integer('packaging')->nullable()->default(1);
            $table->float('weight')->nullable()->default(0);
            $table->float('netto')->nullable()->default(0);
            $table->smallInteger('width')->nullable()->default(0);
            $table->smallInteger('depth')->nullable()->default(0);
            $table->smallInteger('height')->nullable()->default(0);
            $table->string('life_time')->nullable()->comment('Срок службы');
            $table->integer('guarantee_period')->nullable();
            $table->string('forget_buy', 510)->nullable();
            $table->string('buy_with', 510)->nullable();
            $table->string('cheap_goods', 510)->nullable();
            $table->text('video')->nullable();
            $table->string('cert_name')->nullable();
            $table->date('cert_end_date')->nullable();
            $table->string('image')->nullable();
            $table->string('image_mid')->nullable();
            $table->string('image_sm')->nullable();
            $table->foreignUuid('analogue_container_uuid')->nullable()->constrained('analogue_containers', 'uuid')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
