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
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignUuid('partner_uuid')->nullable()->constrained('partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('unp')->nullable();
            $table->string('name')->nullable();
            $table->date('date')->nullable();
            $table->date('date_end')->nullable();
            $table->float('formula', 5, 2)->default(0);
            $table->boolean('is_hide')->nullable()->default(0);
            $table->timestamp('created_at')->nullable()->default(now());
            $table->timestamp('updated_at')->nullable()->default(now());
        });

        \Illuminate\Support\Facades\DB::statement("INSERT INTO `agreements` (`id`, `uuid`, `partner_uuid`, `unp`, `name`, `date`, `date_end`, `formula`) VALUES
(1, '5547878b-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'Отсрочка 2 дня', '2021-01-01', NULL, 0),
(2, '55478788-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'Отсрочка 21 день', '2021-01-01', NULL, 2),
(3, '55478789-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'Отсрочка 30 дней', '2021-01-01', NULL, 3),
(4, 'd41292c8-9fef-11ee-87ab-000c2992d939', NULL, NULL, 'Отсрочка 45 дней', NULL, NULL, 0),
(5, '2a91f8a8-9d80-11ee-bbaa-000c2992d939', NULL, NULL, 'Отсрочка 60 дней', NULL, NULL, 0),
(6, '5547877f-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'Отсрочка 7 дней', '2021-01-01', NULL, 0),
(7, '6fe79195-9da8-11ee-bbaa-000c2992d939', NULL, NULL, 'Отсрочка 90 дней', NULL, NULL, 0),
(8, '5547878c-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'Предоплата 100%', '2021-01-01', NULL, -6),
(9, '3d29b631-432a-11ee-80b3-000c2992d939', NULL, NULL, 'Розница', '2023-01-01', NULL, 0),
(10, '5547878a-1f58-11ec-9891-005056a0b35f', NULL, NULL, 'На реализацию', '2021-01-01', NULL, 4);");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
