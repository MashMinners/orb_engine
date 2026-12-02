<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\DTO;

use F16inkin\ORB\Engine\Utilities\StringFormatter;

class BaseDTO
{
    protected function init(array|string|int $data) : void {
        if (is_string($data)){
            $data = json_decode($data);
        }
        foreach ($data as $key=>$value){
            $camelizedKey = StringFormatter::camelize($key);
            $this->$camelizedKey = $value;
        }
    }

}