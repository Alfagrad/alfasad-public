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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->default(2)->constrained()->cascadeOnUpdate();
            $table->string('name')->nullable();
            $table->string('email')->unique()->index();
            $table->integer('site_role')->nullable()->default(111);
            $table->string('password');
            $table->string('remember_token')->nullable();
            $table->string('login_token')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->nullable();
            $table->integer('city_id')->nullable();
            $table->timestamp('created_at')->nullable()->default(now());
            $table->timestamp('updated_at')->nullable()->default(now());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
