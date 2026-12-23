<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Utilities;

class DateConverter
{
    public static function dateConvertFromUsFormat(string $date) : string {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return '';
        }
        return date('d.m.Y', $timestamp);
    }

}