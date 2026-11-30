<?php

namespace Engine\Utilities;

class DateConverter
{
    public static function dateConvertFromUsFormat(string $date) : string{
        if ($date !== '' AND !$date !== null){
            return date('d.m.Y', strtotime($date));
        }
        return '';
    }

}