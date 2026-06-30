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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('display_name');
            $table->text('value');
            $table->string('details')->nullable();
            $table->string('type')->nullable()->default('text');
            $table->integer('order')->nullable()->default(1);
            $table->timestamp('created_at')->nullable()->default(now());
            $table->timestamp('updated_at')->nullable()->default(now());
        });
        \Illuminate\Support\Facades\DB::statement("INSERT INTO `settings` (`id`, `key`, `display_name`, `value`, `details`, `type`, `order`) VALUES
(1, 'title', 'Site Title', 'Site Title', '', 'text', 22),
(2, 'description', 'Site Description', 'Site Description', '', 'text', 23),
(3, 'logo', 'Site Logo', '', '', 'image', 24),
(4, 'admin_bg_image', 'Admin Background Image', '', '', 'image', 25),
(5, 'admin_title', 'Admin Title', 'Alfastok', '', 'text', 26),
(6, 'admin_description', 'Admin Description', 'Администраторская зона Alfastok', '', 'text', 27),
(7, 'admin_loader', 'Admin Loader', '', '', 'image', 28),
(8, 'admin_icon_image', 'Admin Icon Image', '', '', 'image', 29),
(10, 'header_city_phone_1', 'В шапке: Телефон - Городской', '+375(17)<b>388 62 88</b>', '', 'text', 1),
(11, 'header_vel_phone_1', 'В шапке: Телефон Велком', '+375(29)<b>126 26 26</b>', '', 'text', 2),
(12, 'header_mts_phone_1', 'В шапке: Телефон МТС', '+375(29)<b>563 82 28</b>', '', 'text', 3),
(13, 'header_life_phone_1', 'В шапке: Телефон Life', '', '', 'text', 4),
(14, 'header_price', 'В шапке: скачать прайс', '/prices/price.pdf', '', 'text', 5),
(15, 'header_usd', 'В шапке: курс USD', '3.3', '', 'text', 6),
(16, 'header_usd_mrc', 'В шапке: курс USD МРЦ', '2.9', '', 'text', 7),
(17, 'legal_address', 'В футере: Юр. адрес', '220015, г.Минск, ул. Пономаренко, д.41, ком. 206, ', '', 'text', 8),
(18, 'actual_address', 'В футере: Фактический адрес', 'РБ, г.Минск, ул. Рогачевская,14/14 (Военный городок)                             <br>Координаты: Ш N53º56.627’ , Д E27º44.012', '', 'text', 9),
(19, 'footer_city_phone', 'В футере: Городской', '+375 (17) 388 62 88', '', 'text', 10),
(20, 'footer_fax_phone', 'В футере: Факс', '(факс) +375 (17) 388 71 88', '', 'text', 11),
(21, 'footer_mts_phone', 'В футере: МТС', '+375 (29) 563 82 28', '', 'text', 12),
(22, 'footer_velcom_phone', 'В футере: Velcom', '+375 (29) 126 26 26', '', 'text', 13),
(23, 'footer_copyright', 'В футере: Копирайты', 'ООО «Альфасад» 2022', '', 'text', 14),
(24, 'email_to_head', 'Email директора', 'director@alfastok.by', '', 'text', 15),
(25, 'email_to_other', 'Еmail для остальных', 'admin@alfastok.by', '', 'text', 18),
(26, 'popup_if_expensite_title', 'Заголовок окна если дорого', 'Отлично!', NULL, 'text', 17),
(28, 'popup_if_expensite_text', 'Текст окна если дорого', 'Ваш запрос отправлен менеджеру!', NULL, 'text', 19),
(29, 'update_data_text', 'Текст к обновлению данных', 'Внесенные данные будут сохранены после прохождения проверки модераторами. Контактные телефоны: +375 (17) 388 41 88, +375 (29) 126 26 26', '', 'text', 20),
(30, 'updated_data_text', 'Текст во время обновления данных', 'Ожидайте. Проверка модератора. Контактные телефоны: +375 (17) 388 41 88, +375 (29) 126 26 26', '', 'text', 21),
(31, 'email_from', 'Email От ', 'admin@alfastok.by', NULL, 'text', 20),
(32, 'google_sheet_file_name', 'Google Таблица (Имя файла)', '21vek_by', NULL, 'text', 30),
(33, 'google_sheet_cron', 'Google Таблица (Ежедневный запрос на обновление файла)', '1', NULL, 'checkbox', 31),
(34, 'google_sheet_file_name_shops', 'Google Таблица (Имя файла) для других магазинов', 'price_diler', '', 'text', 32),
(35, 'email_to_service', 'Email в сервис', 'service@alfagrad.com', '', 'text', 17),
(36, 'service_phone_1', 'В футере: Телефон Сервис общий', '+375 (29) 127 26 26', '', 'text', 33),
(37, 'header_service_phone_1', 'В шапке: Телефон Сервис общий', '+375(29)<b>127 26 26</b>', '', 'text', 34),
(38, 'service_phone_2', 'В футере: Телефон Сервис Паша', '+375 (44) 546 28 70', '', 'text', 35),
(39, 'header_service_phone_2', 'В шапке: Телефон Сервис Паша', '+375(44)<b>546 28 70</b>', '', 'text', 36),
(40, 'email_to_secretary', 'Email секретарю', 'alfagrad@alfagrad.com', '', 'text', 16),
(41, 'open_header_vel_phone', 'В шапке открытой части A1', '+375(29)<b>122 66 77</b>', '', 'text', 37),
(42, 'open_footer_velcom_phone', 'В футере открытой части A1', '+375 (29) 122 66 77', '', 'text', 38);");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
