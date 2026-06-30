<?php

namespace App\Exports;

use App\Models\User;
use App\Models\YandexUid;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;


class YandexUidExport implements FromCollection, WithHeadings
{
    /**
     * Возвращает коллекцию данных для экспорта.
     */
    public function collection()
    {
        // Получаем всех пользователей с их UID, если они есть
        $usersWithUids = User::leftJoin('yandex_uids', 'users.id', '=', 'yandex_uids.user_id')
            ->select([
                'users.email',
                'yandex_uids.uid as uid',
                'yandex_uids.created_at as created_at'
            ]);

        // Получаем записи из yandex_uids, у которых нет user_id
        $uidsWithoutUsers = DB::table('yandex_uids')
            ->whereNull('user_id')
            ->select([
                DB::raw('NULL as email'),
                'uid',
                'created_at'
            ]);

        // Объединяем результаты
        $result = $usersWithUids->union($uidsWithoutUsers)->get();

        // Преобразуем данные
        return $result->map(function ($record) {
            return [
                'email' => $record->email ?? 'NULL',
                'uid' => $record->uid ?? $record->email,
                'created_at' => $record->created_at ? (new \Carbon\Carbon($record->created_at))->format('Y-m-d H:i:s') : 'NULL',
            ];
        });
    }




    /**
     * Заголовки для столбцов Excel.
     */
    public function headings(): array
    {
        return [
            'Email',
            'UID',
            'Created At',
        ];
    }

}
