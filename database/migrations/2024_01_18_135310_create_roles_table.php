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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->timestamp('created_at')->nullable()->default(now());
            $table->timestamp('updated_at')->nullable()->default(now());
        });

        \Illuminate\Support\Facades\DB::statement("INSERT INTO `roles` (`id`, `name`, `display_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator', '2017-04-07 09:40:41', '2017-04-07 09:40:41'),
(2, 'user', 'Normal User', '2017-04-07 09:44:39', '2017-04-07 09:44:39'),
(3, 'News_Redactor', 'Редактор новостей', '2017-10-10 06:22:20', '2020-09-24 06:47:29'),
(4, 'Admin_edit orders', 'Admin_edit orders', '2018-04-05 08:37:44', '2018-04-05 08:37:44'),
(5, 'manager', 'Менеджер', '2020-09-18 12:48:47', '2020-09-18 12:49:59'),
(6, 'Редактор вакансий', 'Редактор вакансий', '2022-02-08 11:05:07', '2022-02-08 11:05:07'),
(7, 'Срочная новость Сервис', 'Костров', '2022-03-11 09:15:32', '2022-03-11 09:15:32'),
(8, 'Печать сервисных квитанций', 'print_servis', '2022-08-17 12:16:18', '2022-08-17 12:16:18'),
(9, 'root', 'Root', '2023-12-22 11:01:28', '2023-12-22 11:01:28');");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
