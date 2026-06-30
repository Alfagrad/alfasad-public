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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('role')->nullable()->default('Клиент')->comment('Тип клиента');
            $table->boolean('is_blocked')->nullable()->default(0);
            $table->string('name')->nullable();
            $table->string('email')->index()->nullable()->unique();
            $table->string('company_name')->nullable()->comment('Компания контрагента на которого работает данное физ. лицо');
            $table->integer('unp')->unsigned()->nullable()->index()->comment('УНП контрагента на которого работает данное физ. лицо');
            $table->string('phone')->nullable();
            $table->string('phone_mob')->nullable();
            $table->string('position')->nullable();
            $table->foreignUuid('partner_uuid')->nullable()->constrained('partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('direct_token')->nullable();
            $table->integer('direct_permission')->nullable()->default(0);
            $table->boolean('status')->nullable()->default(0)->comment('1 - успешно отправлен в 1с8');
            $table->boolean('is_checked')->nullable()->default(0)->comment('1 - проверен в 1с8');
            $table->boolean('deleted')->nullable()->default(0)->comment('1 - помечен на удаление в 1с8');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
