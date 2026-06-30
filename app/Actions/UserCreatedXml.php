<?php

namespace App\Actions;

use App\Models\Profile;

class UserCreatedXml
{

    public function __invoke(Profile $profile): string
    {
        $xml = "<?xml version='1.0' encoding='utf-8'?>\n<data version='1.0'>\n";
        // тип отправляемых данных
        $xml .= "<type>user</type>\n";
        // логин (email на сайте)
        $xml .= "<user_email>{$profile->email}</user_email>\n";
        // имя
        $xml .= "<name>{$profile->name}</name>\n";
        // компания
        $xml .= "<company>{$profile->company_name}</company>\n";
        // УНП
        $xml .= "<unp>{$profile->unp}</unp>\n";
        // телефон организации
        $xml .= "<phone>{$profile->phone}</phone>\n";
        // телефон мобильный
        if ($profile->phone_mob)
            $xml .= "<mobile>{$profile->phone_mob}</mobile>\n";
        else
            $xml .= "<mobile/>\n";
        // должность
        if ($profile->position)
            $xml .= "<position>{$profile->position}</position>\n";
        else
            $xml .= "<position/>\n";
        // тип клиента
        $xml .= "<role>{$profile->user_role}</role>\n";
        // заканчиваем
        $xml .= "</data>";

        return $xml;
    }
}
