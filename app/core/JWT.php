<?php

class JWT {

    public static function encode($payload, $secret) {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $body = json_encode($payload);

        $h = self::base64url_encode($header);
        $b = self::base64url_encode($body);
        $sig = hash_hmac('sha256', "$h.$b", $secret, true);

        return "$h.$b." . self::base64url_encode($sig);
    }

    public static function decode($jwt, $secret) {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return false;

        list($h, $b, $s) = $parts;

        $valid = self::base64url_encode(
            hash_hmac('sha256', "$h.$b", $secret, true)
        );

        if ($valid !== $s) return false;

        return json_decode(self::base64url_decode($b), true);
    }

    private static function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64url_decode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }

}
