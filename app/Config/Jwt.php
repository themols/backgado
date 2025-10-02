<?php
namespace App\Config;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;
use Exception;

class Jwt
{
    private static $key = '4d584537caeee3a249494d9f7dead28d6a10691283ed7d367cf2c802a669af1e0ce74ef9f5a43c3a2e1ab67ea9264d57a612aea0893a4e275fc5f4e91709ef3d';
    private static $algo = 'HS256';

    public static function encode(array $payload, $exp = 3600)
    {
        $payload['exp'] = time() + $exp; // expira em 1h por padrão
        return FirebaseJWT::encode($payload, self::$key, self::$algo);
    }

    public static function decode(string $token)
    {
        try {
            return FirebaseJWT::decode($token, new Key(self::$key, self::$algo));
        } catch (Exception $e) {
            return null;
        }
    }
}
