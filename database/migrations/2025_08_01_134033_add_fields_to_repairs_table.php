<?php

use App\Models\Partner;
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
        Schema::table('repairs', function (Blueprint $table) {
            $table->string('document_name')->after('uuid');
            $table->foreignUuid('partner_uuid')->after('document_name')->nullable()->constrained('partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('deletion_mark')->after('works')->default(0);
            $table->integer('state_id')->after('name');
            $table->string('state_name')->after('state_id');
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
        Schema::table('repairs', function (Blueprint $table) {
            $table->dropForeign(['partner_uuid']);
            $table->dropColumn(['document_name', 'partner_uuid', 'deletion_mark', 'state_id', 'state_name']);
        });
    }
};
