<?php

namespace F16inkin\ORB\Engine\Database;

interface IConnector
{
    public static function connect() : \PDO;

}