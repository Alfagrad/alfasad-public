<?php

use App\Enums\CookieConsents;
use App\Models\Profile;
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
        Schema::create('cookie_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Profile::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('session_id')->nullable()->index();
            $table->enum('status', array_column(CookieConsents::cases(), 'value'))->default(CookieConsents::Pending->value);
            $table->dateTime('date');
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
        Schema::dropIfExists('cookie_consents');
    }
};
