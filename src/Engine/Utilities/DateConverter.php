<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Utilities;

class DateConverter
{
    public static function dateConvertFromUsFormat(string $date) : string{
        if ($date !== '' AND !$date !== null){
            return date('d.m.Y', strtotime($date));
        }
        return '';
    }

}