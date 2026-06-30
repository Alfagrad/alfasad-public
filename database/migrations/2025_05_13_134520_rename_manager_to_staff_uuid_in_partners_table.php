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
        Schema::table('partners', function (Blueprint $table) {
            $table->renameColumn('manager', 'staff_uuid');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->foreign('staff_uuid')
                ->references('uuid')
                ->on('staff')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            //
        });
    }
};
