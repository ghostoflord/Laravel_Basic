<?php

namespace App;

enum Gender:string
{
    case MALE = 'male';                 // MALE ---> Nam
    case FEMALE = 'female';             // FEMALE ---> Nữ
    case OTHER = 'other';               // OTHER ---> Khác

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
