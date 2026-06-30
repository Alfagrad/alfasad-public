<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->uuid('price_type_uuid')->nullable()->after('uuid');

            $table->foreign('price_type_uuid')
                ->references('uuid')->on('price_types')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropForeign(['price_type_uuid']);
            $table->dropColumn('price_type_uuid');
        });
    }
};
