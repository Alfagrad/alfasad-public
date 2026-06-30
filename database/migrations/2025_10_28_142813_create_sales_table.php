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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid_document')->unique();
            $table->string('type')->nullable();
            $table->string('type_document')->nullable();
            $table->string('number')->nullable();
            $table->date('date')->nullable();
            $table->uuid('uuid_organization')->nullable()
                ->default('8de4e252-1458-11ec-9891-005056a0b35f');
            $table->uuid('uuid_contractor')->nullable();
            $table->string('unp_contractor')->nullable();
            $table->uuid('uuid_partner')->nullable();
            $table->uuid('uuid_contract')->nullable();
            $table->uuid('uuid_agreement')->nullable();
            $table->uuid('uuid_storage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
