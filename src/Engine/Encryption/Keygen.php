<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Encryption;

class Keygen
{
    public static function generate($keyPath = 'configs/key') : string {
        $key = sodium_crypto_secretbox_keygen();
        $keyForStorage = sodium_bin2hex($key);
        file_put_contents($keyPath, $keyForStorage);
        return $key;
    }

    public static function get(string $storage) : string {
        $key = file_get_contents($storage);
        return sodium_hex2bin($key);
    }

}