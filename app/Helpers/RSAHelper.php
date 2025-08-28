<?php

namespace App\Helpers;

use illuminate\Support\Facades\Storage;

class RSAHelper
{
    protected static function getPrivatekey()
    {
        return Storage::get('keys/private.pem');
    }

    protected static function getPublickey()
    {
        return Storage::get('keys/publik.pem');
    }

    public static function encrypt($plainText)
    {
        $publicKey = self::getPublickey();
        openssl_public_encrypt($plainText, $encrypted, $publicKey);
        return base64_encode($encrypted);
    }

    public static function decrypt($encryptedBase64)
    {
        $privateKey = self::getPrivatekey();
        $encrypted = base64_decode($encryptedBase64);
        openssl_private_decrypt($encrypted, $decrypted, $privateKey);
        return $decrypted;
    }
}